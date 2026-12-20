<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    @vite('resources/css/app.css')
</head>
<body>
    <x-navbar />

    <main class="page-shell">
        @if(session('success'))
            <p class="flash-message">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
