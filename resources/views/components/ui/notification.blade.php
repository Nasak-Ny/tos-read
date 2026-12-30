<div class="pointer-events-none fixed inset-x-4 top-4 z-50 flex justify-center lg:inset-s-auto lg:inset-e-8 lg:top-6"
    x-data="{ message: @js(session('libraryMessage', '')), timer: null }" x-init="if (message) timer = setTimeout(() => message = '', 4500)" x-on:notify.window="
        clearTimeout(timer);
        message = $event.detail.message;
        timer = setTimeout(() => message = '', 5000)
    " role="status" aria-live="polite" aria-atomic="true">
    <div x-show="message" x-cloak class="pointer-events-auto flex w-fit max-w-full items-center gap-3 rounded-control border border-line bg-surface py-2 ps-4 pe-2 shadow-card">
        <x-ui.icon name="check" class="size-5 text-primary" />
        <span x-text="message" class="min-w-0 text-sm font-medium"></span>
        <button type="button" x-on:click="message = ''" aria-label="{{ __('Dismiss notification') }}" class="ui-focus grid size-11 place-items-center rounded-control hover:bg-primary/10">
            <x-ui.icon name="close" class="size-4" />
        </button>
    </div>
</div>
