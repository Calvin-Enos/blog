<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600|fraunces:500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-[#3B2F25]">
        <div class="oat-grid min-h-screen flex flex-col items-center justify-center px-4 py-12">

            <!-- Brand -->
            <a href="/" class="flex items-center gap-3 mb-8">
                <x-application-logo />
                <span class="font-display text-2xl font-semibold tracking-tight">{{ config('app.name', 'Medium') }}</span>
            </a>

            <!-- Card -->
            <div class="relative w-full sm:max-w-md">
                <div class="absolute inset-0 translate-x-2 translate-y-2 rounded-2xl bg-[#E4D8C4] border border-[#D6C7AE]"></div>

                <div class="oat-card relative rounded-2xl bg-[#FBF8F2] border border-[#D6C7AE] px-8 py-10">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
