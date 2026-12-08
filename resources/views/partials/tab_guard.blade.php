@if(auth()->check() && !auth()->user()->isAdmin() && !auth()->user()->allow_tab_switch && !auth()->user()->isTabBlocked())
@php
    $tabPolicySchedule = \App\Models\TabPolicySchedule::current();
    $isPacketTracerLabMode = \App\Models\SiteSetting::isPacketTracerLabMode();
    $isTabPolicyRelaxed = \App\Models\TabPolicySchedule::isRelaxedNow() || $isPacketTracerLabMode;
    $activeRelaxationWindow = $tabPolicySchedule ? [
        'starts_at' => $tabPolicySchedule->starts_at?->toISOString(),
        'ends_at' => $tabPolicySchedule->ends_at?->toISOString(),
    ] : null;
@endphp
<script>
    (() => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (!csrfToken) return;

        const reportUrl = @json(route('tab-violations.store'));
        const policyWindowUrl = @json(route('tab-policy-window'));
        const userId = {{ (int) auth()->id() }};
        const isJudgePage = {{ request()->routeIs('judge.*') ? 'true' : 'false' }};
        const isTabPolicyRelaxed = @json($isTabPolicyRelaxed);
        let packetTracerLabMode = @json($isPacketTracerLabMode);
        const initialPolicyServerNow = @json(now(config('app.timezone'))->toISOString());
        let policyClockOffsetMs = Date.parse(initialPolicyServerNow) - Date.now();
        let activeRelaxationWindow = @json($activeRelaxationWindow);
        let relaxationStartsAt = activeRelaxationWindow ? Date.parse(activeRelaxationWindow.starts_at || '') : NaN;
        let relaxationEndsAt = activeRelaxationWindow ? Date.parse(activeRelaxationWindow.ends_at || '') : NaN;
        let tabPolicyRelaxed = isTabPolicyRelaxed;
        let policyBoundaryTimer = null;
        const createTabId = () => (window.crypto && typeof window.crypto.randomUUID === 'function')
            ? window.crypto.randomUUID()
            : `${Date.now()}-${Math.random().toString(36).slice(2)}`;
        const tabIdStorageKey = `ob_tab_id_${userId}`;
        const navigationGraceStorageKey = `ob_navigation_grace_${userId}`;
        let tabId;
        let navigationGraceUntil = 0;
        try {
            tabId = sessionStorage.getItem(tabIdStorageKey);
            if (!tabId) {
                tabId = createTabId();
                sessionStorage.setItem(tabIdStorageKey, tabId);
            }
            navigationGraceUntil = Number(sessionStorage.getItem(navigationGraceStorageKey)) || 0;
        } catch (e) {
            tabId = createTabId();
        }
        const channelName = `ob_single_tab_user_${userId}`;
        const heartbeatStoragePrefix = `ob_tab_heartbeat_${userId}_`;
        const heartbeatStorageKey = `${heartbeatStoragePrefix}${tabId}`;
        const heartbeatIntervalMs = 1000;
        const heartbeatFreshnessMs = 5000;
        const navigationGraceMs = 2500;

        let isUnloading = false;
        let navigatingUntil = 0;
        let authorizedPdfUntil = 0;
        let viewingAuthorizedPdf = false;
        let violationTriggered = false;
        let lockMessageEl = null;
        let retryButtonEl = null;
        let lastType = null;
        let lastDetails = null;
        let lastHeartbeatAt = 0;
        let lastHeartbeatVisible = false;
        let heartbeatTimer = null;
        const peerHeartbeats = new Map();

        const markSameTabNavigation = () => {
            navigatingUntil = Date.now() + 5000;
            navigationGraceUntil = Date.now() + navigationGraceMs;
            try {
                sessionStorage.setItem(navigationGraceStorageKey, String(navigationGraceUntil));
            } catch (e) {}
        };

        const isAuthorizedPdfLink = (anchor) => {
            if (!anchor || anchor.getAttribute('data-allow-new-tab') !== 'true') {
                return false;
            }
            try {
                const url = new URL(anchor.href, window.location.origin);
                return url.origin === window.location.origin
                    && /^\/judge\/problem\/\d+\/pdf$/i.test(url.pathname);
            } catch (e) {
                return false;
            }
        };

        const showBlockOverlay = () => {
            if (lockMessageEl) return;

            document.querySelectorAll('form button, form input, form select, form textarea').forEach((el) => {
                if (el.type !== 'hidden') el.disabled = true;
            });

            const overlay = document.createElement('div');
            overlay.setAttribute('role', 'alertdialog');
            overlay.setAttribute('aria-modal', 'true');
            overlay.style.cssText = 'position:fixed;inset:0;z-index:100000;display:flex;align-items:center;justify-content:center;padding:1.5rem;background:rgba(15,23,42,.96);color:#fff;text-align:center;';

            const panel = document.createElement('div');
            panel.style.cssText = 'max-width:38rem;padding:2rem;border:1px solid rgba(255,255,255,.2);border-radius:.75rem;background:#1e293b;box-shadow:0 20px 50px rgba(0,0,0,.5);';

            const heading = document.createElement('h1');
            heading.style.cssText = 'margin:0 0 1rem;font-size:1.35rem;color:#fca5a5;';
            heading.textContent = 'Access Blocked due to Browser Tab Policy Violation';

            const message = document.createElement('p');
            message.style.cssText = 'margin:0 0 1.25rem;line-height:1.6;color:#e2e8f0;';
            message.textContent = 'Opening another OfflineBridge tab or an unauthorized new tab is restricted. Recording violation and locking Lab & Judge access...';

            const retry = document.createElement('button');
            retry.type = 'button';
            retry.className = 'btn btn-secondary';
            retry.textContent = 'Retry';
            retry.hidden = true;
            retry.addEventListener('click', () => {
                violationTriggered = false;
                reportViolation(lastType, lastDetails);
            });

            panel.append(heading, message, retry);
            overlay.appendChild(panel);
            document.body.appendChild(overlay);

            lockMessageEl = message;
            retryButtonEl = retry;
        };

        const reportViolation = async (violationType, details) => {
            syncTabPolicyWindow();
            if (violationTriggered || tabPolicyRelaxed) return;
            violationTriggered = true;
            lastType = violationType;
            lastDetails = details;
            showBlockOverlay();

            try {
                const response = await fetch(reportUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    keepalive: true,
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        violation_type: violationType,
                        page_url: window.location.pathname,
                        details: details
                    })
                });
                const result = await response.json();
                if (response.ok && result.status === 'relaxed') {
                    window.location.reload();
                    return;
                }
                if (!response.ok || result.blocked !== true) {
                    throw new Error('Server did not confirm block.');
                }

                window.location.reload();
            } catch (error) {
                if (lockMessageEl) {
                    lockMessageEl.textContent = 'Lab & Judge access is locked. Could not confirm delivery with Master PC; please reload or retry.';
                }
                if (retryButtonEl) retryButtonEl.hidden = false;
            }
        };

        // 1. Intercept clicks on links (allow ONLY explicitly authorized Judge PDF links in new tab)
        document.addEventListener('click', (event) => {
            syncTabPolicyWindow();
            if (violationTriggered || tabPolicyRelaxed) return;
            const anchor = event.target.closest('a[href]');
            if (!anchor) return;

            if (isAuthorizedPdfLink(anchor)) {
                authorizedPdfUntil = Date.now() + 8000;
                return;
            }

            const opensNewTab = event.ctrlKey || event.metaKey || event.shiftKey || event.button === 1
                || anchor.getAttribute('target') === '_blank';

            if (opensNewTab) {
                event.preventDefault();
                event.stopPropagation();
                reportViolation('new_tab_opened', 'Attempted to open an unauthorized link in a new tab.');
                return;
            }

            try {
                const targetUrl = new URL(anchor.href, window.location.origin);
                if (targetUrl.origin === window.location.origin) {
                    markSameTabNavigation();
                }
            } catch (e) {}
        }, true);

        // 2. Intercept middle-click (auxclick)
        document.addEventListener('auxclick', (event) => {
            syncTabPolicyWindow();
            if (violationTriggered || tabPolicyRelaxed || event.button !== 1) return;
            const anchor = event.target.closest('a[href]');
            if (anchor && isAuthorizedPdfLink(anchor)) {
                authorizedPdfUntil = Date.now() + 8000;
                return;
            }
            event.preventDefault();
            event.stopPropagation();
            reportViolation('new_tab_opened', 'Attempted middle-click to open a new browser tab.');
        }, true);

        // 3. Same-tab form submission exemption
        document.addEventListener('submit', () => {
            markSameTabNavigation();
            navigatingUntil = Date.now() + 8000;
        }, true);

        // 4. Intercept browser tab shortcuts when the browser sends them to the page
        document.addEventListener('keydown', (event) => {
            syncTabPolicyWindow();
            if (violationTriggered || tabPolicyRelaxed || event.repeat) return;
            if (!(event.ctrlKey || event.metaKey)) return;

            const key = (event.key || '').toLowerCase();
            if (key === 't' || key === 'n' || key === 'tab' || key === 'pageup' || key === 'pagedown') {
                event.preventDefault();
                reportViolation('shortcut_new_tab', `Pressed restricted browser tab shortcut (${event.key}).`);
            }
        }, true);

        // 5. Detect browser tab switch / '+' New Tab via visibilitychange
        document.addEventListener('visibilitychange', () => {
            syncTabPolicyWindow();
            if (!tabPolicyRelaxed) sendHeartbeat();
            if (violationTriggered || tabPolicyRelaxed) return;

            if (document.visibilityState === 'hidden') {
                if (isUnloading || Date.now() < navigatingUntil) return;
                if (Date.now() < authorizedPdfUntil) {
                    viewingAuthorizedPdf = true;
                    return;
                }
                reportViolation('tab_switched', 'Browser tab hidden after switching tabs or opening a new tab.');
            } else if (document.visibilityState === 'visible') {
                if (viewingAuthorizedPdf) {
                    window.setTimeout(() => {
                        viewingAuthorizedPdf = false;
                        authorizedPdfUntil = 0;
                    }, 200);
                }
            }
        });

        // 6. Strict focus loss on Judge pages (ignoring embedded PDF iframe clicks & authorized PDF tabs)
        if (isJudgePage) {
            window.addEventListener('blur', () => {
                window.setTimeout(() => {
                    syncTabPolicyWindow();
                    if (violationTriggered || tabPolicyRelaxed || isUnloading || Date.now() < navigatingUntil) return;
                    if (viewingAuthorizedPdf || Date.now() < authorizedPdfUntil) return;
                    if (document.activeElement && document.activeElement.tagName === 'IFRAME') return;

                    reportViolation('window_blur', 'Left the Judge window focus during coding.');
                }, 50);
            });
        }

        // 7. Real-time single-tab lock across all OfflineBridge tabs (BroadcastChannel + localStorage fallback)
        let bc = null;
        const isFreshVisibleHeartbeat = (msg) => {
            const timestamp = Number(msg.ts);
            return msg.visible === true
                && Number.isFinite(timestamp)
                && Date.now() - timestamp >= 0
                && Date.now() - timestamp <= heartbeatFreshnessMs;
        };

        const handlePeerSignal = (msg) => {
            syncTabPolicyWindow();
            if (tabPolicyRelaxed || !msg || !msg.id || msg.id === tabId) return;

            if (msg.type === 'TAB_INACTIVE') {
                peerHeartbeats.delete(msg.id);
                return;
            }

            if (msg.type !== 'TAB_HEARTBEAT') return;
            if (!isFreshVisibleHeartbeat(msg)) {
                peerHeartbeats.delete(msg.id);
                return;
            }

            peerHeartbeats.set(msg.id, Number(msg.ts));
            const localHeartbeatIsFresh = lastHeartbeatVisible
                && Date.now() - lastHeartbeatAt <= heartbeatFreshnessMs;
            if (violationTriggered
                || isUnloading
                || document.visibilityState !== 'visible'
                || !localHeartbeatIsFresh
                || Date.now() < navigationGraceUntil) return;

            reportViolation('duplicate_tab', 'Opened a second OfflineBridge browser tab simultaneously.');
        };

        if (typeof BroadcastChannel === 'function') {
            bc = new BroadcastChannel(channelName);
            bc.onmessage = (event) => handlePeerSignal(event.data);
        }

        const sendHeartbeat = () => {
            if (isUnloading || tabPolicyRelaxed) return;
            const message = {
                type: 'TAB_HEARTBEAT',
                id: tabId,
                visible: document.visibilityState === 'visible',
                ts: Date.now()
            };
            lastHeartbeatAt = message.ts;
            lastHeartbeatVisible = message.visible;
            try {
                localStorage.setItem(heartbeatStorageKey, JSON.stringify(message));
            } catch (e) {}
            if (bc) bc.postMessage(message);
        };

        window.addEventListener('storage', (event) => {
            if (!event.key || !event.key.startsWith(heartbeatStoragePrefix)) return;
            if (!event.newValue) {
                peerHeartbeats.delete(event.key.slice(heartbeatStoragePrefix.length));
                return;
            }
            try {
                handlePeerSignal(JSON.parse(event.newValue));
            } catch (e) {}
        });

        const syncTabPolicyWindow = () => {
            const now = Date.now() + policyClockOffsetMs;
            const shouldRelax = packetTracerLabMode || (Number.isFinite(relaxationStartsAt)
                && Number.isFinite(relaxationEndsAt)
                && now >= relaxationStartsAt
                && now < relaxationEndsAt);

            if (shouldRelax === tabPolicyRelaxed) return;
            tabPolicyRelaxed = shouldRelax;

            if (tabPolicyRelaxed) {
                if (heartbeatTimer) {
                    window.clearInterval(heartbeatTimer);
                    heartbeatTimer = null;
                }
                const inactive = { type: 'TAB_INACTIVE', id: tabId, ts: Date.now() };
                if (bc) bc.postMessage(inactive);
                try {
                    localStorage.removeItem(heartbeatStorageKey);
                } catch (e) {}
                return;
            }

            if (document.visibilityState === 'hidden'
                && !isUnloading
                && Date.now() >= navigatingUntil
                && Date.now() >= authorizedPdfUntil) {
                reportViolation('tab_switched', 'Browser tab remained hidden when strict tab blocking resumed.');
                return;
            }

            sendHeartbeat();
            if (!heartbeatTimer) {
                heartbeatTimer = window.setInterval(sendHeartbeat, heartbeatIntervalMs);
            }
        };

        const schedulePolicyBoundaryCheck = () => {
            if (policyBoundaryTimer) {
                window.clearTimeout(policyBoundaryTimer);
                policyBoundaryTimer = null;
            }
            const now = Date.now() + policyClockOffsetMs;
            const nextBoundary = [relaxationStartsAt, relaxationEndsAt]
                .filter((boundary) => Number.isFinite(boundary) && boundary > now)
                .sort((left, right) => left - right)[0];
            if (!Number.isFinite(nextBoundary)) return;

            const delay = Math.min(nextBoundary - now, 2147483647);
            policyBoundaryTimer = window.setTimeout(() => {
                policyBoundaryTimer = null;
                syncTabPolicyWindow();
                schedulePolicyBoundaryCheck();
            }, delay);
        };

        const refreshPolicyWindow = async () => {
            try {
                const response = await fetch(policyWindowUrl, {
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json' }
                });
                if (!response.ok) throw new Error('Could not refresh tab policy window.');
                const policy = await response.json();
                policyClockOffsetMs = Date.parse(policy.server_now) - Date.now();
                packetTracerLabMode = Boolean(policy.packet_tracer_lab_mode);
                activeRelaxationWindow = policy.active_relaxation_window;
                relaxationStartsAt = activeRelaxationWindow ? Date.parse(activeRelaxationWindow.starts_at || '') : NaN;
                relaxationEndsAt = activeRelaxationWindow ? Date.parse(activeRelaxationWindow.ends_at || '') : NaN;
                syncTabPolicyWindow();
                schedulePolicyBoundaryCheck();
            } catch (error) {
                console.error('Tab policy window refresh failed.', error);
            }
        };

        if (!tabPolicyRelaxed) sendHeartbeat();
        try {
            for (let index = 0; index < localStorage.length; index += 1) {
                const key = localStorage.key(index);
                if (!key || !key.startsWith(heartbeatStoragePrefix) || key === heartbeatStorageKey) continue;
                const value = localStorage.getItem(key);
                if (value) handlePeerSignal(JSON.parse(value));
            }
        } catch (e) {}
        if (!tabPolicyRelaxed) {
            heartbeatTimer = window.setInterval(sendHeartbeat, heartbeatIntervalMs);
        }

        const markUnloading = () => {
            isUnloading = true;
            navigationGraceUntil = Date.now() + navigationGraceMs;
            try {
                sessionStorage.setItem(navigationGraceStorageKey, String(navigationGraceUntil));
            } catch (e) {}
            if (heartbeatTimer) {
                window.clearInterval(heartbeatTimer);
                heartbeatTimer = null;
            }
            const inactive = { type: 'TAB_INACTIVE', id: tabId, ts: Date.now() };
            if (bc) bc.postMessage(inactive);
            try {
                localStorage.removeItem(heartbeatStorageKey);
            } catch (e) {}
        };
        const resumeFromBackForwardCache = () => {
            isUnloading = false;
            syncTabPolicyWindow();
            if (tabPolicyRelaxed) return;
            sendHeartbeat();
            if (!heartbeatTimer) {
                heartbeatTimer = window.setInterval(sendHeartbeat, heartbeatIntervalMs);
            }
        };
        window.addEventListener('beforeunload', markUnloading);
        window.addEventListener('pagehide', markUnloading);
        window.addEventListener('pageshow', resumeFromBackForwardCache);
        syncTabPolicyWindow();
        schedulePolicyBoundaryCheck();
        window.setInterval(refreshPolicyWindow, 5000);
        refreshPolicyWindow();
    })();
</script>
@endif
