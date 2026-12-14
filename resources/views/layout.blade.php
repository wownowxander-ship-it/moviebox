<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>movie box</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @yield('head')
    @livewireStyles
</head>
@livewireScripts
  <body>
   @yield('content')
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  </body>

  <footer>
    @yield('footer')
  </footer>
</html>