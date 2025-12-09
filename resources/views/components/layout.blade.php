<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ env('APP_NAME') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon/favicon.png') }}" type="image/x-icon">
    <script>
        var APP_URL = '{{ env('APP_URL') }}';
    </script>
</head>

<body>
    <header class="header">
        <x-header page="{{ $page }}" />
    </header>
    <div class="mainContent">
        <nav class="menu">
            <div class="hamburgue">
                <div></div>
                <div></div>
                <div></div>
            </div>
            <x-menu page="{{ $page }}" />
        </nav>
        <main class="main">
            {{ $slot }}
        </main>
    </div>
    <x-footer />
    <script src="{{ asset('assets/js/script.js') }}"></script>
    
</body>

</html>
