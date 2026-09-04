<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ config('app.name') }}</title>

    <!-- CSS -->
    <link href="{{ asset('backend/assets/libs/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/assets/libs/elegant-icons/style.css') }}" rel="stylesheet"> 
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
</head>

<body>
<section id="container">

    @include('backend.layouts.header')
    @include('backend.layouts.sidebar')

    <!-- MAIN CONTENT -->
    <section id="main-content">
        <section class="wrapper">
            @yield('content')
        </section>
    </section>

</section>

<!-- JS -->
    <script src="{{ asset('backend/assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    
    <script src="{{ asset('backend/assets/libs/jquery/dist/jquery.min.js') }}"></script>

</body>
</html>