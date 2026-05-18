<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Aduan') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-50 font-sans text-gray-900 antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-[minmax(0,1fr)_minmax(26rem,32rem)]">
            <section class="hidden border-r border-gray-200 bg-white px-10 py-12 lg:flex lg:flex-col lg:justify-between">
                <a href="/" class="flex items-center gap-3">
                    <x-application-logo class="h-10 w-10 text-sky-700" />
                    <span class="text-lg font-semibold text-gray-950">Aduan</span>
                </a>

                <div class="max-w-xl">
                    <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Issue reporting workspace</p>
                    <h1 class="mt-4 text-4xl font-semibold tracking-normal text-gray-950">Report issues, track progress, and close resolved work.</h1>
                    <p class="mt-5 text-base leading-7 text-gray-600">Use one account to submit system issues, follow administrator updates, add comments, and confirm when the issue has been resolved.</p>
                    <div class="mt-8 grid gap-3 text-sm text-gray-600">
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                            <p class="font-semibold text-gray-950">Clear submission</p>
                            <p class="mt-1">Capture system name, category, priority, description, and attachments.</p>
                        </div>
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                            <p class="font-semibold text-gray-950">Visible progress</p>
                            <p class="mt-1">Follow status, comments, timeline, and administrator actions.</p>
                        </div>
                    </div>
                </div>

                <p class="text-sm text-gray-500">Frontend prototype for Phase 1 review.</p>
            </section>

            <div class="flex min-h-screen flex-col justify-center px-4 py-8 sm:px-6 lg:px-10">
                <div class="mx-auto w-full max-w-md">
                    <div class="mb-8 lg:hidden">
                        <a href="/" class="flex items-center gap-3">
                            <x-application-logo class="h-10 w-10 text-sky-700" />
                            <span class="text-lg font-semibold text-gray-950">Aduan</span>
                        </a>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
