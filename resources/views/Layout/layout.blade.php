<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>@yield('title', 'VR E-Commerce')</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body class="{{ app()->getLocale() }}">
        @include('Layout.layout_header')
        <div class="body">
            <div class="container">
                @yield('content')
            </div>
        </div>
    </body>
</html>