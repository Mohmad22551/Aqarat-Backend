<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>{{ config('app.name', 'العقارات') }}</title>

    @viteReactRefresh

    @vite([
    
        'resources/css/app.css',
        'resources/js/app.jsx',

    ])

    <x-inertia::head />
</head>

<body>
    <x-inertia::app />
</body>
</html>