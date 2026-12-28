<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101011">
    <title>@yield('title', 'FitZone') · FitZone</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-panel font-sans text-white antialiased selection:bg-brand selection:text-black">
    <main class="grid min-h-screen place-items-center px-4 py-5 sm:px-8 sm:py-10">
        @yield('content')
    </main>
</body>
</html>
