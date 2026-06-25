<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center bg-muted px-4 py-12">
            <div class="w-full max-w-sm">
                <a href="/" wire:navigate class="mb-8 flex justify-center">
                    <x-application-logo class="h-10 w-auto text-foreground" />
                </a>

                <div class="rounded-lg border bg-card p-6 shadow-sm">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
