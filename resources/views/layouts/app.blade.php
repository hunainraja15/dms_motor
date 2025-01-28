@include('layouts.header')
<body class="g-sidenav-show  bg-gray-100">
@include('layouts.sidebar')
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <!-- Navbar -->
@include('layouts.navbar')
    <!-- End Navbar -->
@yield('content')
  </main>
@include('layouts.footer')
@yield('js')
</body>

</html>