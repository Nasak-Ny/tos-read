@props(['title', 'description'])

<header class="grid gap-2">
    <h1 id="auth-heading" class="font-editorial text-[clamp(2.75rem,5vw,3.75rem)] leading-none tracking-tight text-foreground">{{ $title }}</h1>
    <p class="leading-relaxed text-muted">{{ $description }}</p>
</header>
