<?php
$theme = CommonHelper::getBrandTheme();
?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Templates - Seven Bootstrap Admin Template</title>

    <!-- Meta -->
    <meta name="description" content="Marketplace for Bootstrap Admin Dashboards" />
    <meta name="author" content="Bootstrap Gallery" />
    <link rel="canonical" href="https://www.bootstrap.gallery/">
    <meta property="og:url" content="https://www.bootstrap.gallery">
    <meta property="og:title" content="Admin Templates - Dashboard Templates | Bootstrap Gallery">
    <meta property="og:description" content="Marketplace for Bootstrap Admin Dashboards">
    <meta property="og:type" content="Website">
    <meta property="og:site_name" content="Bootstrap Gallery">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="shortcut icon" href="assets/images/favicon.svg" />
    <!-- *************
			************ CSS Files *************
		************* -->
    <link rel="stylesheet" href="{{ asset('admin/assets/fonts/bootstrap/bootstrap-icons.css')}}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/main.min.css')}}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/toastr.min.css')}}" />

  </head>
<style>
        :root {
            @foreach (CommonHelper::getBrandTheme() as $var => $value)
                {{ $var }}: {{ $value }};
            @endforeach

            --dummy-color: '#003D81';
        }
    </style>
  <body class="login-bg">

    <!-- Auth wrapper starts -->
    <div class="auth-wrapper">

        <div class="auth-box">

          <!-- Logo starts -->
          <a href="javascript::void(0)" class="auth-logo mb-4">
            <img src="{{ asset(CommonConstants::LOGIN_PAGE_LOGO_URL)}}" alt="Bootstrap Gallery" />
          </a>
          <form class="ajax-form" data-action="{{ route('admin.login-post') }}" x-data="{ show: false }">
            @csrf
<small class="text-danger error-general"></small>
                    <!-- Username or Email -->
            <div class="mb-2">
                <label class="form-label" for="user">
                    Username or Email <span class="text-red">*</span>
                </label>
                <input
                    type="text"
                    id="user"
                    name="user"
                    class="form-control"
                    placeholder="Enter username or email"
                    value="{{ old('user') }}"
                >
                <small class="text-danger error-user"></small>
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="form-label" for="password">
                    Password <span class="text-red">*</span>
                </label>

                <div class="input-group">
                    <input
                        :type="show ? 'text' : 'password'"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter password"

                    >

                    <button
                        class="btn btn-outline-secondary"
                        type="button"
                        @click="show = !show"
                    >
                        <i :class="show ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                    </button>


                </div>
                <small class="text-danger error-password"></small>
                <div class="form-text">
                    Your password must be 8–20 characters long.
                </div>
            </div>
            {{-- <div class="mb-3 form-check">
                <input
                    type="checkbox"
                    class="form-check-input"
                    id="remember"
                    name="remember"
                    value="1"
                >
                <label class="form-check-label" for="remember">
                    Remember me
                </label>
            </div> --}}

            <!-- Submit -->
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    Sign in
                </button>
            </div>
        </form>


        </div>
        <!-- Authbox ends -->

    </div>
    <!-- Auth wrapper ends -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="{{ asset('admin/assets/js/bootstrap.bundle.min.js') }}"></script>

<!-- Toastr CDN -->
 <script src="{{ asset('admin/assets/js/toastr.min.js')}}"></script>

<script src="//unpkg.com/alpinejs" defer></script>
<script src="{{ asset('js/app.js') }}"></script>

  </body>
</html>
