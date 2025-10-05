<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Font: Figtree -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Tambahan styling -->
    <style>
        html, body {
            overflow-x: hidden;
        }

        body {
            font-family: 'Figtree', sans-serif;
            background-color: #f3f4f6; 
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-900">

    <div class="min-h-screen d-flex flex-column justify-content-center align-items-center py-5 px-3">
        
        <!-- Logo -->
        <div class="mb-4">
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-600" />
            </a>
        </div>

        <!-- Card -->
        <div class="w-100" style="max-width: 420px;">
            <div class="bg-white shadow rounded-3 p-4">
                {{ $slot }}
            </div>
        </div>

    </div>

</body>
</html>
