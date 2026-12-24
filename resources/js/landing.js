import { animateLanding } from './landing-motion';

function connectTheme(root) {
    const control = root.querySelector('[data-landing-theme]');
    const trigger = control.querySelector('summary');
    const choices = Array.from(control.querySelectorAll('input[type="radio"]'));
    const storageKey = 'flux.appearance';

    function syncPreference() {
        let storedPreference;

        try {
            storedPreference = localStorage.getItem(storageKey);
        } catch {}

        const choice = choices.find(({ value }) => value === storedPreference) ?? choices[0];
        choice.checked = true;
        showPreference(choice);
    }

    function showPreference(choice) {
        trigger.setAttribute('aria-label', 'Color theme (' + choice.value + ')');
    }

    function applyPreference({ target }) {
        if (window.Flux.appearance === undefined) {
            window.Flux.applyAppearance(target.value);
        } else {
            window.Flux.appearance = target.value;
        }

        showPreference(target);
    }

    function dismissAfterClick(event) {
        if (event.detail > 0 && choices.includes(event.target)) {
            control.open = false;
            trigger.focus({ preventScroll: true });
        }
    }

    function onStorage(event) {
        if (event.key === storageKey || event.key === null) syncPreference();
    }

    syncPreference();
    control.addEventListener('change', applyPreference);
    control.addEventListener('click', dismissAfterClick);
    window.addEventListener('storage', onStorage);
    control.hidden = false;

    return () => {
        control.removeEventListener('change', applyPreference);
        control.removeEventListener('click', dismissAfterClick);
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
