<div class="flex aspect-square size-10 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
    {{-- <x-app-logo-icon class="size-5 fill-current text-white dark:text-black" /> --}}
    <img src="/images/logo/logo-app.webp" alt="Logo App">
</div>
<div class="ms-1 grid flex-1 text-start text-sm">
    <span class="mb-0.5 line-clamp-2 leading-tight font-semibold">{{ str_replace('_', ' ', ucwords(str_replace('_', ' ', config('app.name')))) }}</span>
</div>
