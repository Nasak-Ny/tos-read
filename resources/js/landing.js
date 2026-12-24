import { animateLanding } from './landing-motion';

function connectTheme(root) {
    const control = root.querySelector('[data-landing-theme]');
    const select = control.querySelector('select');
    const storageKey = 'flux.appearance';

    function syncPreference() {
        try {
            select.value = localStorage.getItem(storageKey) || 'system';
        } catch {
            select.value = 'system';
        }

        if (!select.value) select.value = 'system';
    }

    function applyPreference() {
        if (window.Flux.appearance === undefined) {
            window.Flux.applyAppearance(select.value);
        } else {
            window.Flux.appearance = select.value;
        }
    }

    function onStorage(event) {
        if (event.key === storageKey || event.key === null) syncPreference();
    }

    syncPreference();
    select.addEventListener('change', applyPreference);
    window.addEventListener('storage', onStorage);
    control.hidden = false;

    return () => {
        select.removeEventListener('change', applyPreference);
        window.removeEventListener('storage', onStorage);
    };
}

let mountedRoot;
let unmount;

function mountLanding() {
    const root = document.querySelector('[data-landing]');

    if (!root || root === mountedRoot) return;

    const disconnectTheme = connectTheme(root);
    const stopMotion = animateLanding(root);
    mountedRoot = root;

    unmount = () => {
        stopMotion();
        disconnectTheme();
        mountedRoot = null;
        unmount = null;
    };
}

document.addEventListener('livewire:navigating', () => unmount?.());
document.addEventListener('livewire:navigated', mountLanding);
mountLanding();
