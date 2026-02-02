<?php
$theme = CommonHelper::getBrandTheme();
?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title')</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Meta -->
    <meta name="description" content="Marketplace for Bootstrap Admin Dashboards" />
    <meta name="author" content="Bootstrap Gallery" />
    <link rel="canonical" href="https://www.bootstrap.gallery/">
    <meta property="og:url" content="https://www.bootstrap.gallery">
    <meta property="og:title" content="Admin Templates - Dashboard Templates | Bootstrap Gallery">
    <meta property="og:description" content="Marketplace for Bootstrap Admin Dashboards">
    <meta property="og:type" content="Website">
    <meta property="og:site_name" content="Bootstrap Gallery">
    <link rel="shortcut icon" href="assets/images/favicon.svg" />

    <!-- *************
			************ CSS Files *************
		************* -->
    <link rel="stylesheet" href="{{ asset('admin/assets/fonts/bootstrap/bootstrap-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/main.min.css')}}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/select2.min.css')}}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/toastr.min.css')}}" />



    <!-- *************
			************ Vendor Css Files *************
		************ -->

    <!-- Scrollbar CSS -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/overlay-scroll/OverlayScrollbars.min.css')}}" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  </head>
<style>
        :root {
            @foreach (CommonHelper::getBrandTheme() as $var => $value)
                {{ $var }}: {{ $value }};
            @endforeach

            --dummy-color: '#003D81';
        }
    </style>
  <body>
<!-- GLOBAL AJAX LOADER -->
<div id="ajaxLoader" style="
    display:none;
    position:fixed;
    inset:0;
    background:rgba(255,255,255,0.6);
    z-index:9999;
    align-items:center;
    justify-content:center;
">
    <div class="spinner-border text-primary" role="status"></div>
</div>

    <!-- Page wrapper starts -->
    <div class="page-wrapper">

      <!-- Main container starts -->
      <div class="main-container">

        <!-- Sidebar wrapper starts -->
        <nav id="sidebar" class="sidebar-wrapper">

          <!-- App brand starts -->
          <div class="app-brand p-3 mb-3">
            <a href="javascript::void(0)">
              <img src="{{ asset(CommonConstants::LOGIN_PAGE_LOGO_URL)}}" class="logo" alt="Seven Bootstrap Template" />
            </a>
          </div>
          <!-- App brand ends -->

          <!-- Sidebar menu starts -->
          <div class="sidebarMenuScroll">
            <ul class="sidebar-menu">
              <li class="">
                <a href="">
                  <i class="bi bi-laptop"></i>
                  <span class="menu-text">Analytics</span>
                </a>
              </li>
              @can(['user.view'])
              <li class="">
                <a href="{{ route('admin.index') }}">
                  <i class="bi bi-people"></i>
                  <span class="menu-text">Users</span>
                </a>
              </li>
              @endcan

              <li class="">
                <a href="">
                  <i class="bi bi-bag-check"></i>
                  <span class="menu-text">Orders</span>
                </a>
              </li>
              <li class="">
                <a href="">
                  <i class="bi bi-cart3"></i>
                  <span class="menu-text">Products</span>
                </a>
              </li>
              {{-- <li class="{{ request()->routeIs('admin.categories.index') ? 'active current-page' : '' }}">
                <a href="{{ route('admin.categories.index') }}">
                  <i class="bi bi-tags"></i>
                  <span class="menu-text">Categories</span>
                </a>
              </li> --}}
              <li class="treeview">
                <a href="#!">
                  <i class="bi bi-tags"></i>
                  <span class="menu-text">System Setup</span>
                </a>
                <ul class="treeview-menu">
                  <li class="">
                    <a class="" href="{{ route('admin.roles.index') }}">Roles Setup</a>
                  </li>
                  {{-- <li>
                    <a class=" " href="">Sub Categories</a>
                  </li>
                  <li>
                    <a class=" " href="">Sub Sub Categories</a>
                  </li> --}}
                </ul>
              </li>
              <li class="">
                <a href="">
                  <i class="bi bi-box-seam"></i>
                  <span class="menu-text">Stocks</span>
                </a>
              </li>
              <li class="treeview">
                <a href="#!">
                  <i class="bi bi-window-sidebar"></i>
                  <span class="menu-text">Invoices</span>
                </a>
                <ul class="treeview-menu">
                  <li>
                    <a href="create-invoice.html">Create Invoice</a>
                  </li>
                  <li>
                    <a href="view-invoice.html">View Invoice</a>
                  </li>
                  <li>
                    <a href="invoice-list.html">Invoice List</a>
                  </li>
                </ul>
              </li>

            </ul>
          </div>
          <!-- Sidebar menu ends -->

          <!-- Sidebar settings starts -->
          <div class="sidebar-settings gap-1 d-lg-flex d-none">
            <a href="#" class="settings-icon" data-bs-toggle="tooltip" data-bs-placement="top"
              data-bs-custom-class="custom-tooltip-danger" title="Profile">
              <i class="bi bi-person"></i>
            </a>
            <a href="#" class="settings-icon" data-bs-toggle="tooltip" data-bs-placement="top"
              data-bs-custom-class="custom-tooltip-warning" title=" Tasks">
              <i class="bi bi-clipboard-check"></i>
            </a>
            <a href="#" class="settings-icon" data-bs-toggle="tooltip" data-bs-placement="top"
              data-bs-custom-class="custom-tooltip-success" title=" Widgets">
              <i class="bi bi-box"></i>
            </a>
            <a href="#" class="settings-icon" data-bs-toggle="tooltip" data-bs-placement="top"
              data-bs-custom-class="custom-tooltip-info" title=" Settings">
              <i class="bi bi-gear"></i>
            </a>
            <a href="" class="settings-icon" data-bs-toggle="tooltip" data-bs-placement="top"
              data-bs-custom-class="custom-tooltip-secondary" title="Logout">
              <i class="bi bi-power"></i>
            </a>
          </div>
          <!-- Sidebar settings ends -->

        </nav>
        <!-- Sidebar wrapper ends -->

        <!-- App container starts -->
        <div class="app-container">

          <!-- App header starts -->
          <div class="app-header d-flex align-items-center">

            <!-- Toggle buttons starts -->
            <div class="d-flex">
              <button class="pin-sidebar">
                <i class="bi bi-list lh-1"></i>
              </button>
            </div>
            <!-- Toggle buttons ends -->

            <!-- App brand sm starts -->
            <div class="app-brand-sm d-lg-none d-flex">
              <a href="index.html">
                <img src="assets/images/logo-sm.svg" class="logo" alt="Seven Bootstrap Template" />
              </a>
            </div>
            <!-- App brand sm ends -->

            <!-- Breadcrumb starts -->
            <div class="d-flex align-items-center ms-3">
              {{-- <h5 class="m-0">@yield('title')</h5> --}}
            </div>
            <!-- Breadcrumb ends -->

            <!-- App header actions starts -->
            <div class="header-actions">

              <!-- Search container starts -->
              <div class="search-container d-xl-block d-none mx-3">
                <input type="text" class="form-control" id="searchData" placeholder="Search" />
                <i class="bi bi-search"></i>
              </div>
              <!-- Search container ends -->

              <!-- Header list starts -->
              <div class="d-sm-flex d-none gap-3">
                <div class="dropdown">
                  <a class="dropdown-toggle action-icon" href="#!" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-cart2 lh-1"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end dropdown-300">
                    <h5 class="fw-semibold px-3 py-2">Orders</h5>
                    <div class="scroll250">
                      <div class="dropdown-item py-2 px-3">
                        <div class="position-relative">
                          <span class="badge bg-primary">Purchase</span>
                          <p class="my-1">
                            Item placed for purchase.
                          </p>
                          <p class="small m-0">Today, 06:30pm</p>
                        </div>
                      </div>
                      <div class="dropdown-item py-2 px-3">
                        <div class="position-relative">
                          <span class="badge bg-primary">Account</span>
                          <p class="my-1">
                            $180 deducted from your account.
                          </p>
                          <p class="small m-0">Today, 03:00pm</p>
                        </div>
                      </div>
                      <div class="dropdown-item py-2 px-3">
                        <div class="position-relative">
                          <span class="badge bg-primary">Team</span>
                          <p class="my-1">
                            Daniel joined today.
                          </p>
                          <p class="small m-0">Today, 03:15pm</p>
                        </div>
                      </div>
                      <div class="dropdown-item py-2 px-3">
                        <div class="position-relative">
                          <span class="badge bg-primary">Orders</span>
                          <p class="my-1">
                            Item placed for purchase.
                          </p>
                          <p class="small m-0">Today, 03:30pm</p>
                        </div>
                      </div>
                      <div class="dropdown-item py-2 px-3">
                        <div class="position-relative">
                          <span class="badge bg-primary">Placed</span>
                          <p class="my-1">
                            New item sold.
                          </p>
                          <p class="small m-0">Today, 03:45pm</p>
                        </div>
                      </div>
                    </div>
                    <div class="d-grid m-3">
                      <a href="javascript:void(0)" class="btn btn-primary">View all</a>
                    </div>
                  </div>
                </div>
                <div class="dropdown">
                  <a class="dropdown-toggle action-icon" href="#!" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-exclamation-triangle lh-1"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end dropdown-300">
                    <h5 class="fw-semibold px-3 py-2">Errors</h5>
                    <div class="scroll250">

                      <div class="d-grid gap-2 mt-0 m-3">
                        <div class="border border-primary p-2 rounded-2">
                          <p class="mb-1">Solve critical error</p>
                          <p class="small m-0 opacity-50">Today, 07:30pm</p>
                        </div>
                        <div class="border border-primary p-2 rounded-2">
                          <p class="mb-1">Bug fix</p>
                          <p class="small m-0 opacity-50">Today, 07:45pm</p>
                        </div>
                        <div class="border border-primary p-2 rounded-2">
                          <p class="mb-1">Production issue</p>
                          <p class="small m-0 opacity-50">Today, 8:00pm</p>
                        </div>
                        <div class="border border-primary p-2 rounded-2">
                          <p class="mb-1">New ticket</p>
                          <p class="small m-0 opacity-50">Today, 09:15pm</p>
                        </div>
                        <div class="border border-primary p-2 rounded-2">
                          <p class="mb-1">UI fix</p>
                          <p class="small m-0 opacity-50">Today, 09:45pm</p>
                        </div>
                        <div class="border border-primary p-2 rounded-2">
                          <p class="mb-1">Signup issue</p>
                          <p class="small m-0 opacity-50">Today, 10:45pm</p>
                        </div>
                      </div>
                    </div>
                    <div class="d-grid m-3">
                      <a href="javascript:void(0)" class="btn btn-primary">View all</a>
                    </div>
                  </div>
                </div>
                <div class="dropdown">
                  <a class="dropdown-toggle action-icon" href="#!" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-bell lh-1"></i>
                    {{-- @if($lowStockCount > 0)
                    <span class="count-label">{{ $lowStockCount }}</span>
                    @endif --}}
                  </a>
                  {{-- <div class="dropdown-menu dropdown-menu-end dropdown-300">
                    <h5 class="fw-semibold px-3 py-2">Alerts</h5>
                    <div class="scroll250">
                    @forelse($lowStocks as $stock)
                      <div class="dropdown-item">

                        <div class="">
                          <div class="m-0 d-flex justify-content-between align-items-center py-2">

                            <p class="m-0 small">
                              {{ $stock->product->name }}
                            </p>
                            <span class="badge bg-danger">Low Stock: {{ $stock->quantity }}</span>
                          </div>

                        </div>

                      </div>
                      @empty
                        @endforelse
                    </div>
                  </div> --}}
                </div>
              </div>
              <!-- Header list ends -->

              <!-- User setting starts -->
              <div class="dropdown ms-4">
                <a id="userSettings" class="dropdown-toggle d-flex py-2 align-items-center" href="#!" role="button"
                  data-bs-toggle="dropdown" aria-expanded="false">
                  <img src="{{ asset('admin/assets/images/user3.png')}}" class="rounded-4 img-3x" alt="Bootstrap Gallery" />
                  <div class="ms-2 text-truncate d-lg-flex flex-column d-none">
                    {{-- <p class="text-truncate m-0">{{ Auth::user()->name }}</p> --}}
                    {{-- <span class="small opacity-50 lh-1">{{ Auth::user()->role }}</span> --}}
                  </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow-lg">
                  <a class="dropdown-item d-flex align-items-center" href="#">{{ ucfirst(Auth::user()->name) }} {{ Auth::user()->role_name }}</a>
                  <a class="dropdown-item d-flex align-items-center" href="#"><i
                      class="bi bi-person fs-5 me-2"></i>My Profile</a>
                  <a class="dropdown-item d-flex align-items-center" href="#"><i
                      class="bi bi-gear fs-5 me-2"></i>Settings</a>
                  <a class="dropdown-item d-flex align-items-center" href="#"><i
                      class="bi bi-slash-circle fs-5 me-2"></i>Reset Password</a>
                  <div class="mx-3 mt-2 d-grid">
                    <form action="{{ route('admin.logout') }}" class="ajax-form" method="post">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100">Logout</button>
                    </form>
                  </div>
                </div>
              </div>
              <!-- User setting ends -->

              <!-- Toggle sidebar starts -->
              <div class="d-flex">
                <button class="toggle-sidebar">
                  <i class="bi bi-list lh-1"></i>
                </button>
              </div>
              <!-- Toggle sidebar ends -->

            </div>
            <!-- App header actions ends -->

          </div>
          <!-- App header ends -->

          <!-- App body starts -->
          <div class="app-body">

            @yield('content')

          </div>
            <div class="app-footer">
            <span class="small">© Bootstrap Gallery 2024</span>
          </div>
          <!-- App footer ends -->

        </div>
        <!-- App container ends -->

      </div>
      <!-- Main container ends -->

    </div>
    <!-- Page wrapper ends -->

    <div class="modal fade" id="commonModal" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- ajax content -->
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="sessionExpiredModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title w-100">Session Expired</h5>
            </div>
            <div class="modal-body">
                <p class="mb-0">
                    Your session has expired.<br>
                    Please login again to continue.
                </p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-danger" id="goToLoginBtn">
                    Login Again
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Universal Toast -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100">
    <div id="appToast" class="toast align-items-center border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

    <!-- *************
			************ JavaScript Files *************
		************* -->
    <!-- Required jQuery first, then Bootstrap Bundle JS -->
        <script src="{{ asset('admin/assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/jquery.min.js')}}"></script>
    <script src="{{ asset('admin/assets/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('admin/assets/js/moment.min.js')}}"></script>
    <script src="{{ asset('admin/assets/js/select2.min.js')}}"></script>
    <script src="{{ asset('admin/assets/js/toastr.min.js')}}"></script>

    <!-- *************
			************ Vendor Js Files *************
		************* -->

    <!-- Overlay Scroll JS -->
    <script src="{{ asset('admin/assets/vendor/overlay-scroll/jquery.overlayScrollbars.min.js')}}"></script>
    <script src="{{ asset('admin/assets/vendor/overlay-scroll/custom-scrollbar.js')}}"></script>

    <!-- Apex Charts -->
    {{-- <script src="{{ asset('admin/assets/vendor/apex/apexcharts.min.js')}}"></script> --}}
    {{-- <script src="{{ asset('admin/assets/vendor/apex/custom/home/sparkline.js')}}"></script> --}}
    {{-- <script src="{{ asset('admin/assets/vendor/apex/custom/home/sales.js')}}"></script> --}}
    {{-- <script src="{{ asset('admin/assets/vendor/apex/custom/home/income.js')}}"></script> --}}
    {{-- <script src="{{ asset('admin/assets/vendor/apex/custom/home/visits-conversions.js')}}"></script> --}}
    {{-- <script src="{{ asset('admin/assets/vendor/apex/custom/home/income2.js')}}"></script> --}}

    <!-- Rating -->
    {{-- <script src="{{ asset('admin/assets/vendor/rating/raty.js')}}"></script> --}}
    {{-- <script src="{{ asset('admin/assets/vendor/rating/raty-custom.js')}}"></script> --}}

    <!-- Custom JS files -->
    <script src="{{ asset('admin/assets/js/custom.js')}}"></script>
<script src="{{ asset('admin/assets/js/bootstrap.bundle.min.js') }}"></script>

<!-- Toastr CDN -->
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> --}}

<script src="//unpkg.com/alpinejs" defer></script>
<script src="{{ asset('js/app.js') }}"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


<script>
$(function () {
    $('.select2').select2({
        placeholder: function () {
            return $(this).data('placeholder');
        },
        allowClear: true,
        width: '100%',

        // dropdownParent: $('#addStockModal')
    });
    $('.modal .select2').select2({
    dropdownParent: $('.modal'),
    width: '100%'
});
});
</script>
@if(session()->has('toast'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "4000"
        };

        toastr["{{ session('toast.type') }}"](
            "{{ session('toast.desc') }}",
            "{{ session('toast.title') }}"
        );
    });
</script>
@endif

<script>
    // toastr.options = {
    //     "closeButton": true,
    //     "progressBar": true,
    //     "positionClass": "toast-top-right",
    //     "timeOut": "3000",
    //     "extendedTimeOut": "1000",
    //     "showMethod": "fadeIn",
    //     "hideMethod": "fadeOut"
    // };

</script>
<script>
// Global toast handler for redirects
$(document).ready(function () {
    let successMsg = sessionStorage.getItem('toast_success');

    if (successMsg) {
        toastr.success(successMsg);
        sessionStorage.removeItem('toast_success');
    }
});
</script>
<script>
    @if(session('success'))
        toastr.success("{{ session('success') }}");
    @endif

    @if(session('error'))
        toastr.error("{{ session('error') }}");
    @endif

    @if(session('warning'))
        toastr.warning("{{ session('warning') }}");
    @endif

    @if(session('info'))
        toastr.info("{{ session('info') }}");
    @endif

    @if($errors->any())
        @foreach ($errors->all() as $error)
            toastr.error("{{ $error }}");
        @endforeach
    @endif
</script>
<script>
    let sessionExpiredShown = false;

$(document).ajaxError(function (event, xhr) {

    if (
        xhr.status === 401 &&
        xhr.responseJSON?.type === 'session_expired' &&
        !sessionExpiredShown
    ) {
        sessionExpiredShown = true;

        $('#sessionExpiredModal').modal('show');

        $('#goToLoginBtn').off('click').on('click', function () {
            window.location.href = xhr.responseJSON.redirect;
        });
    }
});

</script>

    @yield('scripts')
  </body>

</html>


