<!-- ====== Navbar Section Start -->
<header x-data="{ navbarOpen: false, scrolled: false }" x-init="window.addEventListener('scroll', () => {
    scrolled = window.scrollY > 50;
});" :class="scrolled ? 'shadow-lg' : ''"
    class="fixed left-0 top-0 z-50 w-full bg-white dark:bg-neutral-800 transition-shadow duration-300">

    <div class="container mx-auto px-4">
        <div class="relative -mx-4 flex items-center justify-be tween">
            <div class="flex w-full items-center justify-between px-4">
                <div class="w-fit max-w-full px-4">
                    <a href="{{ route('home') }}" class="block w-full">
                        <img src="/images/logo/logo-app.webp" alt="logo" class="block size-18 dark:hidden" />
                        <img src="/images/logo/logo-app.webp" alt="logo" class="hidden size-18 dark:block" />
                    </a>
                </div>
                <div>
                    <button @click="navbarOpen = !navbarOpen" :class="navbarOpen && 'navbarTogglerActive'"
                        id="navbarToggler"
                        class="absolute text-accent! right-4 top-1/2 block -translate-y-1/2 rounded-2xl px-3 py-[6px] ring-accent focus:ring-2 lg:hidden">
                        <span class="relative my-[6px] block h-[2px] w-[30px] bg-accent dark:bg-white"></span>
                        <span class="relative my-[6px] block h-[2px] w-[30px] bg-accent dark:bg-white"></span>
                        <span class="relative my-[6px] block h-[2px] w-[30px] bg-accent dark:bg-white"></span>
                    </button>
                    <nav x-transition :class="!navbarOpen && 'hidden'" id="navbarCollapse"
                        class="absolute right-4 top-full w-full max-w-[250px] rounded-2xl bg-neutral-100 md:bg-transparent! dark:bg-neutral-700 px-6 py-5 shadow dark:shadow-white transition-all lg:static lg:block lg:w-full lg:max-w-full lg:bg-transparent lg:shadow-none">
                        <ul class="block md:flex gap-7 md:gap-8">
                            <li>
                                <a href="{{ route('home') }}" wire:navigate
                                    class="flex py-2 text-base font-medium text-neutral-700 hover:text-accent dark:text-neutral-200 lg:inline-flex">
                                    Beranda
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('car.list') }}" wire:navigate
                                    class="flex py-2 text-base font-medium text-neutral-700 hover:text-accent dark:text-neutral-200 lg:inline-flex">
                                    List Mobil
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('home') }}" wire:navigate
                                    class="flex py-2 text-base font-medium text-neutral-700 hover:text-accent dark:text-neutral-200 lg:inline-flex">
                                    Layanan Kami
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="hidden justify-end pr-16 sm:flex lg:pr-0">
                    @if (auth()->check())
                        <flux:button variant="primary" href="{{ route('dashboard') }}" wire:navigate>
                            Dashboard
                        </flux:button>
                    @else
                        <flux:button variant="primary" href="{{ route('login') }}" wire:navigate>
                            Booking Sekarang
                        </flux:button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</header>
<!-- ====== Navbar Section End -->
