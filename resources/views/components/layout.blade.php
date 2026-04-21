@props([
    'title' => 'Receptes',
    'appData' => [],
])

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="site-bg site-bg-left"></div>
    <div class="site-bg site-bg-right"></div>

    <x-navbar />

    <main class="site-main">
        @if (session('status'))
            <div class="flash flash-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="flash flash-error">
                {{ $errors->first() }}
            </div>
        @endif

        {{ $slot }}
    </main>

    <script>
        window.MYSTERY_MEAL = @json($appData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    </script>
    <script type="module" src="{{ asset('js/app.js') }}"></script>
</body>
</html>
