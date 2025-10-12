<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Product Inventory Dashboard')</title>

  <!-- 🖋️ Fonts & Styles -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="{{ asset('themes/product/core.css') }}" rel="stylesheet">
  <link href="{{ asset('themes/product/layout.css') }}" rel="stylesheet">
  <link href="{{ asset('themes/product/components.css') }}" rel="stylesheet">
  <link href="{{ asset('themes/product/utilities.css') }}" rel="stylesheet">
  @stack('styles')
</head>

<body class="bg-light text-dark">
  <div class="d-flex" id="wrapper">

    <!-- 🌈 Sidebar -->
    @include('layouts.sidebar')

    <!-- 📄 Content Wrapper -->
    <div id="content-wrapper" class="flex-grow-1" style="margin-left: 260px;">
      @include('layouts.navbar')

      <main class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h1 class="h3 fw-bold">@yield('title')</h1>
        </div>
        @yield('contents')
      </main>

      @include('layouts.footer')
    </div>
  </div>

  <!-- 🔝 Scroll-to-Top Button -->
  <a class="scroll-to-top rounded position-fixed bottom-0 end-0 m-4 bg-primary text-white text-center" href="#page-top" style="width: 40px; height: 40px; line-height: 40px; border-radius: 50%;">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- ⚙️ Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
      tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl);
      });
    });
  </script>
  @stack('scripts')
</body>
</html>
