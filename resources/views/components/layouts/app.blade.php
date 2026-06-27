<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Firebase PNV — Registration Demo' }}</title>

    {{-- Tailwind via CDN keeps the demo build-free (php artisan serve just works).
         For a production NativePHP app, compile Tailwind with Vite instead. --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full bg-gradient-to-b from-slate-100 to-slate-200 text-slate-900 antialiased">
    {{ $slot }}
</body>
</html>
