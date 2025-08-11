<!-- Trigger UI (only divs visible) -->
<div class="dt-field" id="dtTrigger" role="button" tabindex="0" aria-haspopup="dialog" aria-controls="native-dt">
    <div class="dt-label">Date & time</div>
    <div class="dt-value" id="dtValue">Select…</div>
</div>

<!-- Real native picker (hidden but not display:none!) -->
<input id="native-dt" type="datetime-local" autocomplete="off" />

<style>
    /* Your visible “fake” field */
    .dt-field {
        display: inline-flex;
        align-items: center;
        gap: .75rem;
        padding: .75rem 1rem;
        border: 1px solid #ccc;
        border-radius: .75rem;
        cursor: pointer;
        user-select: none;
    }
    .dt-field:focus { outline: 2px solid #2684ff; outline-offset: 2px; }
    .dt-label { font-size: .9rem; color: #666; }
    .dt-value { font-weight: 600; }

    /* Hide the native input but keep it measurable & interactive for showPicker() */
    #native-dt{
        position: fixed;           /* keep in layout */
        inset: 0 auto auto 0;
        width: 1px; height: 1px;   /* zero-ish size is OK */
        opacity: 0;                /* invisible */
        pointer-events: none;      /* avoid accidental taps */
        border: 0; padding: 0; margin: 0;
        appearance: none;
        background: transparent;
    }
</style>

<script>
    (function () {
        const trigger = document.getElementById('dtTrigger');
        const valueEl = document.getElementById('dtValue');
        const input = document.getElementById('native-dt');

        // Optional: set constraints
        // input.min = '2025-01-01T00:00';
        // input.max = '2026-12-31T23:59';
        // input.step = 60; // seconds

        // Format helper (local, nice)
        const fmt = new Intl.DateTimeFormat(undefined, {
            year: 'numeric', month: 'short', day: '2-digit',
            hour: '2-digit', minute: '2-digit'
        });

        function updateLabelFromInput() {
            if (!input.value) { valueEl.textContent = 'Select…'; return; }
            // datetime-local is local time without TZ; new Date() interprets it as local
            const d = new Date(input.value.replace(' ', 'T'));
            if (!isNaN(d)) valueEl.textContent = fmt.format(d);
        }

        function openNativePicker() {
            // Most modern browsers (Chromium, Safari 16.4+) support showPicker()
            if (typeof input.showPicker === 'function') {
                input.showPicker();
            } else {
                // Fallbacks: focus + click can open the picker on some browsers
                input.focus({ preventScroll: true });
                input.click();
            }
        }

        // Click/keyboard open
        trigger.addEventListener('click', openNativePicker);
        trigger.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openNativePicker(); }
        });

        // Reflect changes
        input.addEventListener('change', updateLabelFromInput);
        input.addEventListener('input', updateLabelFromInput);

        // Public API example (optional): get/set programmatically
        window.customDateTime = {
            get value() { return input.value; },                 // "YYYY-MM-DDThh:mm"
            set value(v) { input.value = v; updateLabelFromInput(); },
            get date()  { return input.value ? new Date(input.value) : null; }
        };

        // Initial
        updateLabelFromInput();

        // Progressive enhancement: if datetime-local not supported, fallback to separate pickers
        (function checkSupport() {
            const t = document.createElement('input');
            t.setAttribute('type', 'datetime-local');
            // If unsupported, type will revert to "text"
            if (t.type !== 'datetime-local') {
                console.warn('datetime-local not supported — consider date+time fallback.');
            }
        })();
    })();
</script>
