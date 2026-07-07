<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'InternTrack')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100" style="background: linear-gradient(180deg, #eef2f9 0%, #e6ecf5 100%);">
    <main class="w-100 px-3" style="max-width: 440px;">
        @yield('content')
    </main>
</body>
</html>