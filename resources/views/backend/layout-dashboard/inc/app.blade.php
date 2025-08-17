<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    @include('backend.layout-dashboard.inc.head')

    @yield('custom_style')
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      @include('backend.layout-dashboard.inc.header')
      <!--end::Header-->
      <!--begin::Sidebar-->
      @include('backend.layout-dashboard.inc.sidebar')
      <!--end::Sidebar-->
      <!--begin::App Main-->
      <main class="app-main" style="height: 100vh">
        @yield('content')
        <!--end::App Content-->
      </main>
      <!--end::App Main-->
      @include('backend.layout-dashboard.inc.footer')
      <!--begin::Footer-->
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    @include('backend.layout-dashboard.inc.vendor')

    @yield('custom_js')
  </body>
  <!--end::Body-->
</html>
