<!doctype html>
<html lang="en">
  <!--begin::Head-->
  @include('backend.auth.inc.head')

  @yield('custom_style')
  <!--end::Head-->
  <!--begin::Body-->
  <body class="login-page bg-body-secondary">
    @yield('content')
    <!-- /.login-box -->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    @include('backend.auth.inc.vendor')
    <!--end::OverlayScrollbars Configure-->

    @yield('custom_script')
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>
