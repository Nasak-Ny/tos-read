@fluxAppearance

<script data-navigate-once>
    (() => {
        const applyAppearance = window.Flux.applyAppearance;

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
            if (window.Flux.appearance === undefined) {
                try {
                    applyAppearance(localStorage.getItem('flux.appearance') || 'system');
                } catch {
                    applyAppearance('system');
                }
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
