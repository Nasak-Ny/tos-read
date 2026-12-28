import { animateLanding } from './landing-motion';

let mountedRoot;
let unmount;

function mountLanding() {
    const root = document.querySelector('[data-landing]');

    if (!root || root === mountedRoot) return;

    const stopMotion = animateLanding(root);
    mountedRoot = root;

    unmount = () => {
        stopMotion();
        mountedRoot = null;
        unmount = null;
    };
}

document.addEventListener('livewire:navigating', () => unmount?.());
document.addEventListener('livewire:navigated', mountLanding);
mountLanding();
