<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel')</title>

    @include('partials.styles')
</head>

<body class="boxed-size">

    @include('partials.sidebar')

    <div class="container-fluid">
        <div class="main-content d-flex flex-column">

            @include('partials.header')

            <div class="main-content-container overflow-hidden">
                {{-- PAGE CONTENT yaha aayega --}}
                @yield('content')
            </div>

            <div class="flex-grow-1"></div>

            @include('partials.sweetalert')

            @include('partials.footer')
        </div>
    </div>

    @include('partials.theme_settings')
    @include('partials.scripts')
</body>

</html>