@fluxAppearance

<script data-navigate-once>
    (() => {
        const applyAppearance = window.Flux.applyAppearance;

        function applySavedAppearance() {
            let preference;
            try {
                preference = localStorage.getItem('flux.appearance');
            } catch {}

            applyAppearance(['light', 'dark'].includes(preference) ? preference : 'system');
        }

        document.addEventListener('livewire:navigated', applySavedAppearance);

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
            if (window.Flux.appearance === undefined) {
                applySavedAppearance();
            }
        });

        window.addEventListener('storage', ({ key, newValue }) => {
            if (key !== 'flux.appearance' && key !== null) return;

            const appearance = ['light', 'dark'].includes(newValue) ? newValue : 'system';

            if (window.Flux.appearance === undefined) {
                applyAppearance(appearance);
            } else {
                window.Flux.appearance = appearance;
            }
        });
    })();
</script>
