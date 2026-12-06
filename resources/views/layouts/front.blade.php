
<!DOCTYPE html>
<html lang="my">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="@yield('meta_description', 'မင်းဧရာ - မြန်မာ့ရိုးရာအစားအစာနှင့် ခေတ်မီဧည့်ဝတ်ကျေပွန်မှု')">

    <title>
        @yield('title', 'မင်းဧရာ | MIN AYEYAR')
    </title>

    <!-- Bootstrap 5 -->
    <link rel="stylesheet"
          href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">

    <!-- Custom CSS -->
    <link rel="stylesheet"
          href="{{ asset('assets/css/style.css') }}">

</head>

<body>

    <!-- SHARED NAVBAR -->
    @include('partials.navbar')

    <!-- PAGE CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- SHARED FOOTER -->
    @include('partials.footer')

    <!-- jQuery -->
    <script src="{{ asset('assets/vendor/jquery-4.0.0.min.js') }}"></script>

    <!-- Bootstrap 5 -->
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Custom JavaScript -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
