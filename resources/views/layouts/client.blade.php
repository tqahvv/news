<!DOCTYPE html>
<html lang="vi">

<head>
    <title>@yield('title')</title>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="Startoday.com">
    <meta name="description" content="Trang thông tin giải trí">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/client/images/favicon.svg') }}">

    <!-- Google Font -->
    <link rel="preconnect" href="https:/client//fonts.gstatic.com">
    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/client/vendor/font-awesome/css/all.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/client/vendor/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/client/vendor/tiny-slider/tiny-slider.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/client/vendor/plyr/plyr.css') }}">

    <!-- Theme CSS -->
    <link id="style-switch" rel="stylesheet" type="text/css" href="{{ asset('assets/client/css/style.css') }}">

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-XZ4W34ZJ0L"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-XZ4W34ZJ0L');
    </script>

</head>

<body>
    @include('client.partials.header')

    <main>
        @if (View::hasSection('breadcrumb'))
            @include('client.partials.breadcrumb')
        @endif

        @yield('content')
    </main>

    <div class="container">
        <div class="border-bottom border-primary border-2 opacity-1"></div>
    </div>

    @include('client.partials.footer')

    <div class="back-top"><i class="bi bi-arrow-up-short"></i></div>



    <script src="{{ asset('assets/client/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/client/vendor/tiny-slider/tiny-slider.js') }}"></script>
    <script src="{{ asset('assets/client/vendor/sticky-js/sticky.min.js') }}"></script>

    <script src="{{ asset('assets/client/vendor/plyr/plyr.js') }}"></script>
    <script src="{{ asset('assets/client/vendor/plyr/video.js') }}"></script>
    <script>
        const player = new Plyr('#player');
    </script>
    <script src="{{ asset('assets/client/js/functions.js') }}"></script>

</body>

</html>
