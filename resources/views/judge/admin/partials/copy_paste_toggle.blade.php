@php($copyPasteEnabled = (bool) $enabled)
<input type="hidden" name="copy_paste_enabled" id="copyPasteEnabled" value="{{ $copyPasteEnabled ? '1' : '0' }}">
<button
    type="button"
    id="copyPasteToggle"
    class="btn {{ $copyPasteEnabled ? 'btn-primary' : 'btn-secondary' }}"
    aria-label="Toggle copy/paste for students"
    aria-pressed="{{ $copyPasteEnabled ? 'true' : 'false' }}">
    Copy/paste: {{ $copyPasteEnabled ? 'Allowed' : 'Blocked' }}
</button>
<script>
    (() => {
        const toggle = document.getElementById('copyPasteToggle');
        const value = document.getElementById('copyPasteEnabled');

        toggle.addEventListener('click', () => {
            const enabled = toggle.getAttribute('aria-pressed') !== 'true';
            toggle.setAttribute('aria-pressed', String(enabled));
            toggle.classList.toggle('btn-primary', enabled);
            toggle.classList.toggle('btn-secondary', !enabled);
            toggle.textContent = `Copy/paste: ${enabled ? 'Allowed' : 'Blocked'}`;
            value.value = enabled ? '1' : '0';
        });
    })();
</script>
