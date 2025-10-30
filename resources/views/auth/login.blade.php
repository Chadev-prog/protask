<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>

  {{-- CSS du template --}}
  <link rel="shortcut icon" type="image/png" href="{{ asset('backSite/assets/images/logos/favicon.png') }}" />
  <link rel="stylesheet" href="{{ asset('backSite/assets/css/styles.min.css') }}" />
</head>

<body>
  <!-- Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
       data-sidebar-position="fixed" data-header-position="fixed">
    <div class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <!-- Logo -->
                <a href="{{ url('/') }}" class="text-nowrap logo-img text-center d-block py-3 w-100">
                  <img src="{{ asset('backSite/assets/images/logos/dark-logo.svg') }}" width="180" alt="Logo">
                </a>
                <p class="text-center">Welcome Back 👋</p>

                {{-- Statut (ex: mot de passe reset) --}}
                @if (session('status'))
                  <div class="alert alert-success py-2 mb-3">{{ session('status') }}</div>
                @endif

                {{-- Formulaire de connexion --}}
                <form method="POST" action="{{ route('login') }}">
                  @csrf

                  {{-- Email --}}
                  <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                      type="email"
                      name="email"
                      id="email"
                      class="form-control @error('email') is-invalid @enderror"
                      value="{{ old('email') }}"
                      required
                      autofocus
                      autocomplete="username"
                    >
                    @error('email')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  {{-- Password --}}
                  <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input
                      type="password"
                      name="password"
                      id="password"
                      class="form-control @error('password') is-invalid @enderror"
                      required
                      autocomplete="current-password"
                    >
                    @error('password')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  {{-- Remember + Forgot password --}}
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                      <input class="form-check-input primary" type="checkbox" name="remember" id="remember">
                      <label class="form-check-label text-dark" for="remember">Remember this Device</label>
                    </div>
                    @if (Route::has('password.request'))
                      <a class="text-primary fw-bold" href="{{ route('password.request') }}">Forgot Password?</a>
                    @endif
                  </div>

                  {{-- Submit --}}
                  <button type="submit" class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2">Sign In</button>

                  {{-- Register link --}}
                  @if (Route::has('register'))
                    <div class="d-flex align-items-center justify-content-center">
                      <p class="fs-4 mb-0 fw-bold">New here?</p>
                      <a class="text-primary fw-bold ms-2" href="{{ route('register') }}">Create an account</a>
                    </div>
                  @endif
                </form>
              </div>
            </div>
          </div> <!-- /.col -->
        </div> <!-- /.row -->
      </div>
    </div>
  </div>

  {{-- JS du template --}}
  <script src="{{ asset('backSite/assets/libs/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('backSite/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
