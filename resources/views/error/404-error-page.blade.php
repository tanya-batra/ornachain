<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>403 - Access Denied</title>
    <!-- Styles -->
    @include('partials.styles')
</head>

<body class="boxed-size">
    <div class="container-fluid">
        <div class="main-content d-flex flex-column p-0">
            <div class="m-auto text-center">

                <!-- Error Image -->
                <img src="{{ asset('images/403-error-forbidden.avif') }}" class="mw-430 mb-4 w-100" alt="403 Error">




                <!-- Back Button -->
                <div> <a href="{{ route('admin.dashboard') }}" class="btn btn-primary py-2 px-4 fs-16 fw-medium">
                        <span class="d-inline-block py-1">Back To Home</span>
                    </a></div>
            </div>
        </div>
    </div>

    @include('partials.scripts')
</body>

</html>