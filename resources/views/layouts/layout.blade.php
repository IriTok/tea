<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/css/nav.css', 'resources/css/footer.css', 'resources/js/app.js'])
    @stack('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>@yield('title')</title>
</head>
@include('layouts.nav')
<body>
<div class="container-main">
    <div class="">
        <div class="row">
        @if (session()->has('success'))
        <div class="">
            {{session('success')}}
        </div>
        @endif
            @yield('content')
        </div>
    </div>
</div>
</body>
@include('layouts.footer')
</html>