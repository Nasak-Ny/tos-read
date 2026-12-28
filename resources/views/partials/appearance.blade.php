<style>
    :root.dark { color-scheme: dark; }
    [x-cloak] { display: none !important; }
</style>

<script data-navigate-once>
    (() => {
        // Keep the original preference key so existing readers retain their choice.
        const key = 'flux.appearance';
        const system = matchMedia('(prefers-color-scheme: dark)');

        function savedMode() {
            try {
                const value = localStorage.getItem(key);
                if (value === 'light' || value === 'dark') return value;
            } catch {}

            return 'system';
        }

        function apply(mode) {
            document.documentElement.classList.toggle('dark', mode === 'dark' || (mode === 'system' && system.matches));
        }

        let mode = savedMode();
        apply(mode);

        document.addEventListener('alpine:init', () => {
            Alpine.store('appearance', {
                get preference() {
                    return this.mode;
                },
                set preference(value) {
                    this.mode = value;
                    apply(value);
                    try {
                        if (value === 'system') localStorage.removeItem(key);
                        else localStorage.setItem(key, value);
                    } catch {}
                },
                mode,
            });
        });

        function sync() {
            mode = savedMode();
            if (window.Alpine?.store('appearance')) Alpine.store('appearance').mode = mode;
            apply(mode);
        }

        document.addEventListener('livewire:navigated', sync);
        window.addEventListener('pageshow', event => { if (event.persisted) sync(); });
        window.addEventListener('storage', event => { if ([key, null].includes(event.key)) sync(); });
        system.addEventListener('change', () => apply(window.Alpine?.store('appearance')?.mode ?? mode));
    })();
</script>
