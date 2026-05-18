<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Aduan') }} Admin</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-50 font-sans text-gray-900 antialiased">
        <x-flash-popup />

        <div class="min-h-screen lg:flex">
            <aside class="border-b border-gray-200 bg-gray-950 text-white lg:flex lg:min-h-screen lg:w-64 lg:flex-col lg:border-b-0">
                <div class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-5">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <x-application-logo class="h-9 w-9 text-sky-300" />
                        <span class="text-base font-semibold">Aduan Admin</span>
                    </a>
                </div>

                <nav class="flex gap-1 overflow-x-auto px-4 pb-4 text-sm font-medium sm:px-6 lg:block lg:space-y-1 lg:px-3">
                    <a href="{{ route('admin.dashboard') }}" @class(['block rounded-md px-3 py-2', 'bg-white/10 text-white' => request()->routeIs('admin.dashboard'), 'text-gray-300 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.dashboard')])>Dashboard</a>
                    <a href="{{ route('admin.issues.index') }}" @class(['block rounded-md px-3 py-2', 'bg-white/10 text-white' => request()->routeIs('admin.issues.*'), 'text-gray-300 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.issues.*')])>Issues</a>
                    <a href="#" class="block rounded-md px-3 py-2 text-gray-300 hover:bg-white/10 hover:text-white">Notifications</a>
                    <a href="{{ route('dashboard') }}" class="block rounded-md px-3 py-2 text-gray-300 hover:bg-white/10 hover:text-white">User View</a>
                </nav>

                <div class="border-t border-white/10 px-4 py-4 sm:px-6 lg:mt-auto lg:px-3">
                    <div class="mb-3 min-w-0">
                        <p class="truncate text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
                        <p class="truncate text-xs text-gray-400">{{ Auth::user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center justify-center rounded-md border border-white/10 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:ring-offset-2 focus:ring-offset-gray-950">
                            Log Out
                        </button>
                    </form>
                </div>
            </aside>

            <div class="min-w-0 flex-1">
                <header class="border-b border-gray-200 bg-white">
                    <div class="flex min-h-16 flex-col justify-center gap-2 px-4 py-4 sm:px-6 lg:px-8">
                        {{ $header ?? '' }}
                    </div>
                </header>

                <main class="px-4 py-6 sm:px-6 lg:px-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
