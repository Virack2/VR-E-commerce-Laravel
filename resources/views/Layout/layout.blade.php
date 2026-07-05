<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <title>VR E-Commerce</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body>
        @include('Layout.layout_header')
        <div class="body">
            <p>Body</p>
        </div>
    </body>
</html>