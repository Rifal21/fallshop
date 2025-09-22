<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Fallshop</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="author" content="Fallshop">
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <meta name="description" content="FallShop">
    <!-- favicon icon -->
    <link rel="shortcut icon" href="{{ asset('images/fallshop-bg.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/fallshop-bg.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('images/fallshop-bg.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('images/fallshop-bg.png') }}">
    <!-- google fonts preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- style sheets and font icons  -->
    <link rel="stylesheet" href="{{ asset('css/vendors.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/icon.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/style.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/responsive.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/fashion-store.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body data-mobile-nav-style="classic">
    @include('users.layouts.partials.navbar')
    @yield('content')
    <!-- end section -->
    @include('users.layouts.partials.footer')
    <!-- javascript libraries -->
    <script type="text/javascript" src="{{ asset('js/jquery.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/vendors.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                // text: '{{ session('success') }}',
                title: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 1500,
            })
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                position: 'top-end',
                toast: true,
                // text: '{{ session('error') }}',
                title: '{{ session('error') }}',
                showConfirmButton: false,
                timer: 1500,
                timerProgressBar: true
            })
        </script>
    @endif

    @if (session('warning'))
        <script>
            Swal.fire({
                icon: 'warning',
                position: 'top-end',
                toast: true,
                // text: '{{ session('warning') }}',
                title: '{{ session('warning') }}',
                showConfirmButton: false,
                timer: 1500,
                timerProgressBar: true
            })
        </script>
    @endif
</body>

</html>
