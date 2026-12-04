@extends('layouts.app')

@section('title', $problem->title)

@section('content')
<style>
    .code-editor-shell {
        --editor-bg: #0c111b;
        --editor-surface: #121a27;
        --editor-border: #283548;
        --editor-text: #d7e0ed;
        --editor-muted: #8290a4;
        --editor-gutter: #0a0f18;
        position: relative;
        overflow: hidden;
        border: 1px solid var(--editor-border);
        border-radius: 0.85rem;
        background: var(--editor-bg);
        color: var(--editor-text);
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.14);
    }
    .code-editor-shell[data-theme="light"] {
        --editor-bg: #fbfcfe;
        --editor-surface: #f0f3f8;
        --editor-border: #d7dee8;
        --editor-text: #253247;
        --editor-muted: #718096;
        --editor-gutter: #f2f5f9;
    }
    .code-editor-shell:not(.is-enhanced) .code-editor-gutter,
    .code-editor-shell:not(.is-enhanced) .code-editor-active-line,
    .code-editor-shell:not(.is-enhanced) .code-editor-highlight,
    .code-editor-shell:not(.is-enhanced) .code-editor-suggestions { display: none; }
    .code-editor-toolbar,
    .code-editor-statusbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        min-height: 2.75rem;
        padding: 0.45rem 0.8rem;
        background: var(--editor-surface);
    }
    .code-editor-toolbar { border-bottom: 1px solid var(--editor-border); }
    .code-editor-statusbar {
        min-height: 2.35rem;
        border-top: 1px solid var(--editor-border);
        color: var(--editor-muted);
        font-size: var(--font-size-xs);
    }
    .code-editor-toolbar-title,
    .code-editor-toolbar-actions,
    .code-editor-status-group {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }
    .code-editor-toolbar-title { font-size: var(--font-size-sm); font-weight: 700; }
    .code-editor-toolbar-language {
        padding: 0.18rem 0.45rem;
        border: 1px solid var(--editor-border);
        border-radius: 0.35rem;
        color: var(--editor-muted);
        font-size: var(--font-size-xs);
        font-weight: 600;
    }
    .code-editor-language-dot {
        width: 0.55rem;
        height: 0.55rem;
        border-radius: 50%;
        background: #61afef;
        box-shadow: 0 0 0 3px rgba(97, 175, 239, 0.15);
    }
    .code-editor-toolbar-button {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.55rem;
        border: 1px solid transparent;
        border-radius: 0.45rem;
        background: transparent;
        color: var(--editor-muted);
        font: inherit;
        font-size: var(--font-size-xs);
        cursor: pointer;
    }
    .code-editor-toolbar-button:hover,
    .code-editor-toolbar-button:focus-visible {
        border-color: var(--editor-border);
        color: var(--editor-text);
        outline: none;
    }
    .code-editor-toolbar kbd {
        padding: 0.08rem 0.28rem;
        border: 1px solid var(--editor-border);
        border-radius: 0.25rem;
        color: var(--editor-muted);
        font: inherit;
    }
    .code-editor-search {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.55rem 0.75rem;
        border-bottom: 1px solid var(--editor-border);
        background: var(--editor-surface);
    }
    .code-editor-search[hidden] { display: none; }
    .code-editor-search input {
        min-width: 0;
        width: 100%;
        padding: 0.4rem 0.55rem;
        border: 1px solid var(--editor-border);
        border-radius: 0.4rem;
        background: var(--editor-bg);
        color: var(--editor-text);
        font: inherit;
        font-size: var(--font-size-xs);
    }
    .code-editor-search-count { min-width: 4.5rem; color: var(--editor-muted); font-size: var(--font-size-xs); text-align: center; }
    .code-editor-viewport {
        position: relative;
        height: 31rem;
        overflow: hidden;
        background: var(--editor-bg);
    }
    .code-editor-gutter {
        position: absolute;
        z-index: 3;
        top: 0;
        bottom: 0;
        left: 0;
        width: 3.4rem;
        overflow: hidden;
        padding: 1rem 0.75rem 1rem 0.25rem;
        background: var(--editor-gutter);
        color: var(--editor-muted);
        font: 0.88rem/1.55 Consolas, 'Courier New', monospace;
        text-align: right;
        user-select: none;
    }
    .code-editor-gutter-lines { display: block; will-change: transform; }
    .code-editor-active-line {
        position: absolute;
        z-index: 0;
        top: 0;
        right: 0;
        left: 3.4rem;
        height: 1.55em;
        border-left: 2px solid rgba(96, 165, 250, 0.65);
        background: rgba(96, 165, 250, 0.08);
        pointer-events: none;
        will-change: transform;
    }
    .code-editor-shell[data-theme="light"] .code-editor-active-line {
        border-left-color: rgba(37, 99, 235, 0.6);
        background: rgba(37, 99, 235, 0.07);
    }
    .code-editor-highlight {
        position: absolute;
        z-index: 1;
        top: 0;
        left: 0;
        min-width: 100%;
        margin: 0;
        padding: 1rem 1rem 1rem 4.25rem;
        overflow: visible;
        color: var(--editor-text);
        font: 0.88rem/1.55 Consolas, 'Courier New', monospace;
        white-space: pre;
        pointer-events: none;
        tab-size: 4;
        will-change: transform;
    }
    .code-editor-highlight code { font: inherit; }
    .code-editor-highlight .token-keyword { color: #c792ea; }
    .code-editor-highlight .token-type { color: #82aaff; }
    .code-editor-highlight .token-builtin { color: #82aaff; }
    .code-editor-highlight .token-function { color: #82aaff; }
    .code-editor-highlight .token-string { color: #c3e88d; }
    .code-editor-highlight .token-number { color: #f78c6c; }
    .code-editor-highlight .token-comment { color: #718096; font-style: italic; }
    .code-editor-highlight .token-preprocessor { color: #ffcb6b; }
    .code-editor-highlight .token-constant { color: #ff9cac; }
    .code-editor-highlight .token-operator { color: #89ddff; }
    .code-editor-highlight .code-search-match {
        border-radius: 0.15rem;
        background: rgba(245, 158, 11, 0.32);
        color: inherit;
    }
    .code-editor-highlight .code-search-match.is-active {
        background: rgba(245, 158, 11, 0.65);
        outline: 1px solid rgba(245, 158, 11, 0.8);
    }
    #code.code-editor-field {
        position: absolute;
        z-index: 2;
        inset: 0;
        width: 100%;
        height: 100%;
        min-height: 0;
        margin: 0;
        padding: 1rem 1rem 1rem 4.25rem;
        resize: none;
        overflow: auto;
        border: 0;
        border-radius: 0;
        outline: none;
        background: transparent;
        box-shadow: none;
        color: var(--editor-text);
        caret-color: #f8fafc;
        font: 0.88rem/1.55 Consolas, 'Courier New', monospace;
        white-space: pre;
        tab-size: 4;
    }
    #code.code-editor-field:focus {
        border: 0;
        outline: none;
        background: transparent;
        box-shadow: none;
    }
    .code-editor-shell.is-enhanced #code.code-editor-field {
        color: transparent;
        -webkit-text-fill-color: transparent;
    }
    #code.code-editor-field::selection { background: rgba(96, 165, 250, 0.32); }
    .code-editor-shell[data-theme="light"] #code.code-editor-field { caret-color: #1e293b; }
    .code-editor-suggestions {
        position: absolute;
        z-index: 5;
        display: none;
        width: min(24rem, calc(100% - 1rem));
        max-height: 15rem;
        overflow-y: auto;
        padding: 0.3rem;
        border: 1px solid var(--editor-border);
        border-radius: 0.55rem;
        background: var(--editor-surface);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
    }
    .code-editor-suggestions.is-open { display: block; }
    .code-editor-suggestion {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        width: 100%;
        padding: 0.55rem 0.65rem;
        border: 0;
        border-radius: 0.35rem;
        background: transparent;
        color: var(--editor-text);
        text-align: left;
        cursor: pointer;
    }
    .code-editor-suggestion[aria-selected="true"],
    .code-editor-suggestion:hover { background: rgba(100, 116, 139, 0.22); }
    .code-editor-suggestion-label {
        font-family: Consolas, 'Courier New', monospace;
        font-weight: 700;
    }
    .code-editor-suggestion-detail {
        color: var(--editor-muted);
        font-size: var(--font-size-xs);
        text-align: right;
    }
    .code-editor-status-group strong { color: var(--editor-text); font-weight: 600; }
    @media (max-width: 640px) {
        .code-editor-status-shortcuts { display: none; }
        .code-editor-viewport { height: 25rem; }
        .code-editor-toolbar, .code-editor-statusbar { padding-right: 0.55rem; padding-left: 0.55rem; }
    }
    .problem-statement { white-space: normal; }
    .problem-statement p { margin: 0 0 0.65rem; }
    .problem-statement p:empty { display: none; }
    .problem-statement ul,
    .problem-statement ol {
        margin: 0 0 var(--space-3);
        padding-left: 1.5rem;
    }
    .problem-statement ul { list-style: disc; }
    .problem-statement ol { list-style: decimal; }
    .problem-statement li { margin-bottom: var(--space-1); }
    .problem-statement pre {
        margin: 0.5rem 0 1rem;
        padding: 0.75rem 1rem;
        background: var(--bg-surface-hover);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-md);
        color: var(--text-main);
        overflow-x: auto;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }
    .problem-statement code {
        padding: 0.1em 0.3em;
        background: var(--bg-surface-hover);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-sm);
        color: var(--text-main);
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        overflow-wrap: anywhere;
    }
    .problem-statement pre code { padding: 0; background: transparent; }
</style>
@php
    $serverNow = now();
    $isUpcoming = $problem->isUpcoming($serverNow);
    $isEnded = $problem->isEnded($serverNow);
    $hasSchedule = $problem->start_time !== null || $problem->end_time !== null;
    $canCopyPaste = auth()->check() && $problem->isCopyPasteAllowedFor(auth()->user());
@endphp
<div style="display: flex; flex-direction: column; gap: var(--space-4);">
    <div>
        <a href="{{ route('judge.index') }}" style="color: var(--primary); text-decoration: none;">&larr; All problems</a>
    </div>

    @if($hasSchedule)
        <div class="card" id="problemSchedule"
             data-start="{{ $problem->start_time?->timestamp ? $problem->start_time->timestamp * 1000 : '' }}"
             data-end="{{ $problem->end_time?->timestamp ? $problem->end_time->timestamp * 1000 : '' }}"
             data-server-now="{{ $serverNow->timestamp * 1000 }}">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: var(--space-3); flex-wrap: wrap;">
                <span class="badge {{ $isEnded ? 'badge-warning' : ($isUpcoming ? 'badge-neutral' : 'badge-success') }}" data-schedule-status>
                    {{ $isEnded ? 'Time Expired / Contest Ended' : ($isUpcoming ? 'Upcoming' : 'Live') }}
                </span>
                <span data-schedule-countdown-wrap {{ $isUpcoming || $problem->end_time ? '' : 'hidden' }}>
                    <span data-schedule-countdown-label>{{ $isUpcoming ? 'Starts in:' : 'Time Remaining:' }}</span>
                    <strong data-schedule-countdown style="font-variant-numeric: tabular-nums;">00:00:00</strong>
                </span>
            </div>
        </div>
    @endif

    @if(session('success'))
        <div class="card" role="status" style="border-color: var(--color-success-text); color: var(--color-success-text);">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="card" role="alert" style="border-color: var(--color-danger-text); color: var(--color-danger-text);">
            @foreach($errors->all() as $error)
                <p style="margin: 0 0 var(--space-1);">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if(session('judge_result'))
        @php($result = session('judge_result'))
        @php($verdictClass = $result['verdict'] === 'Accepted' ? 'badge-success' : (in_array($result['verdict'], ['Wrong Answer', 'Time Limit Exceeded'], true) ? 'badge-warning' : 'badge-danger'))
        <div class="card" role="status" style="display: flex; flex-direction: column; gap: var(--space-2);">
            <div style="display: flex; align-items: center; gap: var(--space-3); flex-wrap: wrap;">
                <strong>Submission #{{ $result['id'] }}</strong>
                <span class="badge {{ $verdictClass }}">{{ $result['verdict'] }}</span>
            </div>
            @if($result['details'])
                <pre style="white-space: pre-wrap; overflow-wrap: anywhere; margin: 0; color: var(--text-muted);">{{ $result['details'] }}</pre>
            @endif
        </div>
    @endif

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 360px), 1fr)); gap: var(--space-4); align-items: start;">
        <section class="card" @if($hasPdf) aria-label="UVa problem PDF" @else aria-labelledby="problem-title" @endif>
            @if($hasPdf)
                <iframe src="{{ route('judge.problem.pdf', $problem->id) }}#toolbar=1&amp;view=FitH" title="UVa problem PDF" class="w-100" style="width: 100%; height: 82vh; border: none; border-radius: 8px;"></iframe>
            @else
                <div style="display: flex; justify-content: space-between; gap: var(--space-3); flex-wrap: wrap; margin-bottom: var(--space-4);">
                    <h2 id="problem-title" style="margin: 0; color: var(--text-main);">{{ $problem->title }}</h2>
                    <span class="badge badge-neutral">{{ $problem->time_limit }} sec / {{ $problem->memory_limit }} MB</span>
                </div>
                <div class="problem-description problem-statement" style="line-height: 1.6; color: var(--text-main);">{!! $descriptionHtml !!}</div>

                @foreach($sampleCases as $index => $sample)
                    <div style="margin-top: var(--space-5);">
                        <h3 style="margin-bottom: var(--space-2);">Sample Input {{ $index + 1 }}</h3>
                        <pre style="white-space: pre-wrap; overflow-wrap: anywhere; padding: var(--space-3); background: var(--bg-body); border-radius: var(--radius-md);">{{ $sample->input }}</pre>
                        <h3 style="margin: var(--space-4) 0 var(--space-2);">Sample Output {{ $index + 1 }}</h3>
                        <pre style="white-space: pre-wrap; overflow-wrap: anywhere; padding: var(--space-3); background: var(--bg-body); border-radius: var(--radius-md);">{{ $sample->expected_output }}</pre>
                    </div>
                @endforeach
            @endif
        </section>

        <section class="card" id="submissionEditor" aria-labelledby="submission-title">
            <h2 id="submission-title" style="margin-top: 0;">Submit solution</h2>
            <form method="POST" action="{{ route('judge.submit') }}" style="display: flex; flex-direction: column; gap: var(--space-3);">
                @csrf
                <input type="hidden" name="judge_problem_id" value="{{ $problem->id }}">

                <label for="language" class="form-label">Language</label>
                <select id="language" name="language" class="form-select" required>
                    <option value="cpp" {{ old('language', 'cpp') === 'cpp' ? 'selected' : '' }}>C++17</option>
                    <option value="python" {{ old('language') === 'python' ? 'selected' : '' }}>Python 3</option>
                </select>

                <label for="code" class="form-label">Source code</label>
                <div class="code-editor-shell" id="codeEditor" data-theme="dark">
                    <div class="code-editor-toolbar">
                        <div class="code-editor-toolbar-title">
                            <span class="code-editor-language-dot" aria-hidden="true"></span>
                            <span>Code editor</span>
                            <strong class="code-editor-toolbar-language" data-editor-language>C++17</strong>
                        </div>
                        <div class="code-editor-toolbar-actions">
                            <button class="code-editor-toolbar-button" type="button" data-search-toggle>
                                Find <kbd>Ctrl F</kbd>
                            </button>
                            <button class="code-editor-toolbar-button" type="button" data-theme-toggle aria-pressed="false">Light theme</button>
                        </div>
                    </div>
                    <div class="code-editor-search" data-editor-search hidden>
                        <input id="editorSearch" type="search" aria-label="Find in source code" placeholder="Find in code">
                        <button class="code-editor-toolbar-button" type="button" data-search-previous aria-label="Previous match">↑</button>
                        <button class="code-editor-toolbar-button" type="button" data-search-next aria-label="Next match">↓</button>
                        <span class="code-editor-search-count" data-search-count aria-live="polite"></span>
                        <button class="code-editor-toolbar-button" type="button" data-search-close aria-label="Close search">×</button>
                    </div>
                    <div class="code-editor-viewport">
                        <div class="code-editor-gutter" aria-hidden="true"><span class="code-editor-gutter-lines" id="codeGutter">1</span></div>
                        <div class="code-editor-active-line" id="codeActiveLine" aria-hidden="true"></div>
                        <pre class="code-editor-highlight" id="codeHighlight" aria-hidden="true"><code id="codeHighlightContent"></code></pre>
                        <textarea id="code" name="code" class="form-textarea code-editor-field" rows="20" required maxlength="64000" spellcheck="false" autocorrect="off" autocapitalize="off" autocomplete="off" role="combobox" aria-autocomplete="list" aria-haspopup="listbox" aria-expanded="false" aria-controls="codeSuggestions" aria-describedby="codeEditorHelp">{{ old('code') }}</textarea>
                        <div id="codeSuggestions" class="code-editor-suggestions" role="listbox" aria-label="Code suggestions"></div>
                    </div>
                    <div class="code-editor-statusbar" role="status" aria-live="off">
                        <div class="code-editor-status-group">
                            <strong data-status-language>C++17</strong>
                            <span id="editorPosition">Ln 1, Col 1</span>
                            <span id="editorLines">1 line</span>
                        </div>
                        <span class="code-editor-status-shortcuts" id="codeEditorHelp">Ctrl+Space complete · Ctrl+/ comment · Tab indent</span>
                    </div>
                </div>
                <p style="font-size: var(--font-size-xs); color: var(--text-muted); margin: 0;">Maximum 64 KB. Code is sent only to a configured isolated Windows VM runner; it is never executed directly by the web server.</p>

                <button class="btn btn-primary" type="submit" data-submit-button {{ $problem->testCases->isEmpty() || $isUpcoming || $isEnded ? 'disabled' : '' }}>
                    {{ $isEnded ? 'Time Expired' : 'Submit Code' }}
                </button>
            </form>
        </section>
    </div>
</div>
<script src="{{ asset('js/judge-editor.js') }}" defer></script>
@if(!$canCopyPaste)
<script>
    (() => {
        const editor = document.getElementById('submissionEditor');
        const textarea = document.getElementById('code');
        if (!editor || !textarea) return;

        const warningMessage = 'Copy-paste is disabled for students. Please write your code manually.';
        let lastWarningAt = 0;
        let violationRequestStarted = false;
        let lastViolationType = null;
        let lockMessage;
        let retryButton;

        const showPasteWarning = () => {
            const now = Date.now();
            if (now - lastWarningAt < 1000) return;
            lastWarningAt = now;

            if (typeof window.showToast === 'function') {
                window.showToast('Editor restricted', warningMessage, 'warning');
                return;
            }

            const warning = document.createElement('div');
            warning.setAttribute('role', 'alert');
            warning.style.cssText = 'position:fixed;right:1rem;bottom:1rem;z-index:9999;padding:.75rem 1rem;border-radius:.5rem;background:#7f1d1d;color:#fff;box-shadow:0 8px 24px rgba(0,0,0,.25);';
            warning.textContent = warningMessage;
            document.body.appendChild(warning);
            window.setTimeout(() => warning.remove(), 3500);
        };

        const lockEditor = () => {
            textarea.readOnly = true;
            const submitButton = editor.querySelector('[data-submit-button]');
            if (submitButton) submitButton.disabled = true;
            document.querySelector('.app-container')?.setAttribute('inert', '');

            const overlay = document.createElement('div');
            overlay.setAttribute('role', 'alertdialog');
            overlay.setAttribute('aria-modal', 'true');
            overlay.style.cssText = 'position:fixed;inset:0;z-index:100000;display:flex;align-items:center;justify-content:center;padding:1.5rem;background:rgba(15,23,42,.96);color:#fff;text-align:center;';

            const panel = document.createElement('div');
            panel.style.cssText = 'max-width:36rem;padding:2rem;border:1px solid rgba(255,255,255,.2);border-radius:.75rem;background:#1e293b;';
            const heading = document.createElement('h1');
            heading.textContent = 'Access Blocked due to Copy-Paste Policy Violation';
            const message = document.createElement('p');
            message.textContent = 'Recording this policy violation. Access to this problem is being blocked.';
            const retry = document.createElement('button');
            retry.type = 'button';
            retry.className = 'btn btn-secondary';
            retry.textContent = 'Retry recording violation';
            retry.hidden = true;
            retry.addEventListener('click', () => {
                violationRequestStarted = false;
                reportViolation(lastViolationType);
            });

            panel.append(heading, message, retry);
            overlay.appendChild(panel);
            document.body.appendChild(overlay);
            lockMessage = message;
            retryButton = retry;
        };

        const reportViolation = async (violationType) => {
            if (violationRequestStarted) return;
            violationRequestStarted = true;
            lastViolationType = violationType;
            showPasteWarning();
            if (!lockMessage) lockEditor();

            try {
                const csrfToken = textarea.form.querySelector('input[name="_token"]')?.value;
                if (!csrfToken) throw new Error('Missing request security token.');

                const response = await fetch(@json(route('judge.problems.violation')), {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        problem_id: {{ $problem->id }},
                        violation_type: violationType
                    })
                });
                const result = await response.json();
                if (!response.ok || result.blocked !== true) {
                    throw new Error('The server did not confirm the block.');
                }

                window.location.replace(@json(route('judge.show', $problem->id)));
            } catch (error) {
                lockMessage.textContent = 'Unable to record the violation. This editor remains locked; retry the request to complete the block.';
                retryButton.hidden = false;
                if (typeof window.showToast === 'function') {
                    window.showToast('Violation not recorded', 'The editor remains locked. Retry to record the block.', 'danger');
                }
            }
        };

        ['paste', 'copy', 'cut', 'drop', 'contextmenu', 'dragover', 'dragstart'].forEach((eventName) => {
            textarea.addEventListener(eventName, (event) => {
                event.preventDefault();
                if (['paste', 'copy', 'cut'].includes(eventName)) {
                    reportViolation(eventName);
                } else {
                    showPasteWarning();
                }
            });
        });

        textarea.addEventListener('keydown', (event) => {
            const modifier = event.ctrlKey || event.metaKey;
            const key = event.key.toLowerCase();
            let violationType = null;

            if (modifier && key === 'c') violationType = 'copy';
            if (modifier && key === 'v') violationType = 'paste';
            if (modifier && key === 'x') violationType = 'cut';
            if (key === 'insert' && (modifier || event.shiftKey)) {
                violationType = event.shiftKey ? 'paste' : 'copy';
            }

            if (violationType) {
                event.preventDefault();
                reportViolation(violationType);
            }
        });
    })();
</script>
@endif
@if($hasSchedule)
<script>
    (() => {
        const schedule = document.getElementById('problemSchedule');
        const start = schedule.dataset.start ? Number(schedule.dataset.start) : null;
        const end = schedule.dataset.end ? Number(schedule.dataset.end) : null;
        const status = schedule.querySelector('[data-schedule-status]');
        const countdownWrap = schedule.querySelector('[data-schedule-countdown-wrap]');
        const countdownLabel = schedule.querySelector('[data-schedule-countdown-label]');
        const countdown = schedule.querySelector('[data-schedule-countdown]');
        const serverStart = Number(schedule.dataset.serverNow);
        const clientStart = performance.now();
        const button = document.querySelector('[data-submit-button]');
        const hasTestCases = {{ $problem->testCases->isNotEmpty() ? 'true' : 'false' }};
        const format = (seconds) => {
            const hours = Math.floor(seconds / 3600);
            const minutes = Math.floor((seconds % 3600) / 60);
            const remainder = seconds % 60;
            return [hours, minutes, remainder].map((part) => String(part).padStart(2, '0')).join(':');
        };
        const update = () => {
            const now = serverStart + (performance.now() - clientStart);
            if (start !== null && now < start) {
                status.textContent = 'Upcoming';
                status.className = 'badge badge-neutral';
                countdownWrap.hidden = false;
                countdownLabel.textContent = 'Starts in:';
                countdown.textContent = format(Math.max(0, Math.floor((start - now) / 1000)));
                button.disabled = true;
                button.textContent = 'Starts Soon';
                return;
            }

            if (end !== null && now >= end) {
                status.textContent = 'Time Expired / Contest Ended';
                status.className = 'badge badge-warning';
                countdownWrap.hidden = false;
                countdownLabel.textContent = 'Time Remaining:';
                countdown.textContent = '00:00:00';
                button.disabled = true;
                button.textContent = 'Time Expired';
                return;
            }

            status.textContent = 'Live';
            status.className = 'badge badge-success';
            if (end !== null) {
                countdownWrap.hidden = false;
                countdownLabel.textContent = 'Time Remaining:';
                countdown.textContent = format(Math.max(0, Math.floor((end - now) / 1000)));
            } else {
                countdownWrap.hidden = true;
            }
            button.disabled = !hasTestCases;
            button.textContent = 'Submit Code';
        };
        update();
        window.setInterval(update, 1000);
    })();
</script>
@endif
@endsection
