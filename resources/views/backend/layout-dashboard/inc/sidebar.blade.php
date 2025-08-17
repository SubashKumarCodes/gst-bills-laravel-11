<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
      <a href="./index.html" class="brand-link">
        <img src="{{ asset('assets/img/AdminLTELogo.png') }}" alt="gst billing" class="brand-image opacity-75 shadow"/>
        <span class="brand-text fw-light">Gst Billing</span>
      </a>
    </div>
    <div class="sidebar-brand">
      <a href="./index.html" class="brand-link">
        <img src="{{ asset('assets/img/user2-160x160.jpg') }}" alt="{{ Auth::user()->name }}" class="brand-image opacity-75 shadow"/>
        <span class="brand-text fw-light">{{ Auth::user()->name }}</span>
      </a>
    </div>

    <div class="sidebar-wrapper">
      <nav class="mt-2">

        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
          
            <li class="nav-item menu-open">

            <ul class="nav nav-treeview">
              
              <li class="nav-item">
                <a href="{{ url('admin/dashboard') }}" class="nav-link @if(Request::segment(2) != 'dashboard') active @endif">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>Dashboard</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ url('admin/parties-type') }}" class="nav-link  @if(Request::segment(2) != 'parties-type') active @endif">
                  <i class="nav-icon bi bi-person"></i>
                  <p>Parties Type</p>
                </a>
              </li>


              <li class="nav-item">
                <a href="{{ url('admin/parties') }}" class="nav-link  @if(Request::segment(2) != 'parties') active @endif">
                  <i class="nav-icon bi bi-person"></i>
                  <p>Parties</p>
                </a>
              </li>


              <li class="nav-item">
                <a href="{{ url('admin/gst_bills') }}" class="nav-link  @if(Request::segment(2) != 'gst_bills') active @endif">
                  <i class="nav-icon bi bi-person"></i>
                  <p>Gst Bills</p>
                </a>
              </li>


              <li class="nav-item">
                <a href="{{ url('admin/my_account') }}" class="nav-link  @if(Request::segment(2) != 'my_account') active @endif">
                  <i class="nav-icon bi bi-person"></i>
                  <p>My Account</p>
                </a>
              </li>

            </ul>
          </li>
          
        </ul>
        <!--end::Sidebar Menu-->
      </nav>
    </div>
    <!--end::Sidebar Wrapper-->
  </aside>