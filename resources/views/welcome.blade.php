<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Aduan') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-gray-900 antialiased">
        <div class="min-h-screen">
            <header class="border-b border-gray-200">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <a href="/" class="flex items-center gap-3">
                        <x-application-logo class="h-9 w-9 text-sky-700" />
                        <span class="text-base font-semibold">Aduan</span>
                    </a>

                    <nav class="flex items-center gap-3 text-sm font-medium">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-md bg-gray-900 px-4 py-2 text-white">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-md px-4 py-2 text-gray-700 hover:bg-gray-100">Log in</a>
                            <a href="{{ route('register') }}" class="rounded-md bg-gray-900 px-4 py-2 text-white">Register</a>
                        @endauth
                    </nav>
                </div>
            </header>

            <main>
                <section class="border-b border-gray-200 bg-gray-50">
                    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:px-8 lg:py-16">
                        <div class="flex flex-col justify-center">
                            <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Issue Reporting System</p>
                            <h1 class="mt-3 max-w-2xl text-4xl font-bold leading-tight text-gray-950 sm:text-5xl">
                                Report issues, track progress, and close the loop.
                            </h1>
                            <p class="mt-5 max-w-2xl text-base leading-7 text-gray-600">
                                A focused support workspace for users to submit system problems and administrators to review, prioritize, resolve, and communicate status clearly.
                            </p>
                            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="inline-flex justify-center rounded-md bg-sky-700 px-5 py-3 text-sm font-semibold text-white hover:bg-sky-800">Open dashboard</a>
                                @else
                                    <a href="{{ route('register') }}" class="inline-flex justify-center rounded-md bg-sky-700 px-5 py-3 text-sm font-semibold text-white hover:bg-sky-800">Create account</a>
                                    <a href="{{ route('login') }}" class="inline-flex justify-center rounded-md border border-gray-300 bg-white px-5 py-3 text-sm font-semibold text-gray-800 hover:bg-gray-50">Sign in</a>
                                @endauth
                            </div>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                            <div class="flex items-start justify-between gap-4 border-b border-gray-200 pb-4">
                                <div>
                                    <p class="text-sm font-semibold text-gray-950">ISS-2026-000001</p>
                                    <p class="mt-1 text-sm text-gray-500">Dashboard report fails to export</p>
                                </div>
                                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">Submitted</span>
                            </div>
                            <div class="mt-5 grid gap-3 sm:grid-cols-3">
                                <div class="rounded-md border border-gray-200 p-3">
                                    <p class="text-xs text-gray-500">Priority</p>
                                    <p class="mt-1 text-sm font-semibold text-orange-700">High</p>
                                </div>
                                <div class="rounded-md border border-gray-200 p-3">
                                    <p class="text-xs text-gray-500">Category</p>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">Report Issue</p>
                                </div>
                                <div class="rounded-md border border-gray-200 p-3">
                                    <p class="text-xs text-gray-500">Owner</p>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">Unassigned</p>
                                </div>
                            </div>
                            <div class="mt-5 space-y-4">
                                <div class="flex gap-3">
                                    <div class="mt-1 h-2.5 w-2.5 rounded-full bg-blue-600"></div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-950">Issue submitted</p>
                                        <p class="text-sm text-gray-500">Admin team receives a to-do notification.</p>
                                    </div>
                                </div>
                                <div class="flex gap-3">
                                    <div class="mt-1 h-2.5 w-2.5 rounded-full bg-gray-300"></div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-950">Review and resolve</p>
                                        <p class="text-sm text-gray-500">Status updates keep the reporter informed.</p>
                                    </div>
                                </div>
                                <div class="flex gap-3">
                                    <div class="mt-1 h-2.5 w-2.5 rounded-full bg-gray-300"></div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-950">User confirms closure</p>
                                        <p class="text-sm text-gray-500">Resolved issues are closed by the reporter.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
