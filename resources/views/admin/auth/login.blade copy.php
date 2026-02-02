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
    <link rel="shortcut icon" href="assets/images/favicon.svg" />

    <!-- *************
			************ CSS Files *************
		************* -->
    <link rel="stylesheet" href="{{ asset('admin/assets/fonts/bootstrap/bootstrap-icons.css')}}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/main.min.css')}}" />
    <script src="//unpkg.com/alpinejs" defer></script>
  </head>

  <body class="login-bg">

    <!-- Auth wrapper starts -->
    <div class="auth-wrapper">

      <!-- Form starts -->
      <form action="index.html">

        <!-- Authbox starts -->
        <div class="auth-box">

          <!-- Logo starts -->
          <a href="index.html" class="auth-logo mb-4">
            <img src="{{ asset(CommonConstants::LOGIN_PAGE_LOGO_URL)}}" alt="Bootstrap Gallery" />
          </a>
         <div x-data="{ loginType: 'email', showPassword: false }">

    <!-- Login Type -->
            <div class="mb-3">
                <label class="form-label">Login using</label>
                <div class="d-flex gap-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" value="email" x-model="loginType" id="loginEmail">
                        <label class="form-check-label" for="loginEmail">Email</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" value="username" x-model="loginType" id="loginUsername">
                        <label class="form-check-label" for="loginUsername">Username</label>
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div class="mb-2" x-show="loginType === 'email'">
                <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                <input
                    type="email"
                    id="email"
                    class="form-control"
                    placeholder="Enter email"
                    wire:model.defer="email"
                >
            </div>

            <!-- Username -->
            <div class="mb-2" x-show="loginType === 'username'">
                <label class="form-label" for="username">User Name <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="username"
                    class="form-control"
                    placeholder="Enter username"
                    wire:model.defer="username"
                >
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="form-label">Password <span class="text-danger">*</span></label>

                <div class="input-group">
                    <input
                        :type="showPassword ? 'text' : 'password'"
                        class="form-control"
                        placeholder="Enter password"
                        wire:model.defer="password"
                    >

                    <button
                        class="btn btn-outline-secondary"
                        type="button"
                        @click="showPassword = !showPassword"
                    >
                        <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                    </button>
                </div>
            </div>



          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">Signin</button>
          </div>

        </div>
        <!-- Authbox ends -->

      </form>
      <!-- Form ends -->

    </div>
    <!-- Auth wrapper ends -->

  </body>

</html>
