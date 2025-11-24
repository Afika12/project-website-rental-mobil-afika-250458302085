<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">

<head>
    @include('partials.head-general')
    @yield('head')
</head>

<body class="min-h-screen  relative">
    {{-- Start Navbar --}}

    <x-layouts.general.navbar />

    {{-- End Navbar --}}

    <div class="mt-[72px] md:mt-20">
        {{ $slot }}
    </div>

    {{-- Start Toast --}}

    <flux:toast position="top end" />

    {{-- End Toast --}}

    {{-- Star Footer --}}

    <x-layouts.general.footer />

    {{-- End Footer --}}
    @fluxScripts

</body>

</html>
