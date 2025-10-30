<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', env('APP_NAME')) | {{ env('APP_NAME') }}</title>
  <link rel="shortcut icon" type="image/png" href="{{ asset('backSite/assets/images/logos/favicon.png') }}" />
  <link rel="stylesheet" href="{{ asset('backSite/assets/css/styles.min.css') }}" />
  <style>
      /* Header fixe */
      .app-header {
          position: fixed;
          top: 0;
          left: 0;
          right: 0;
          z-index: 1030;
      }
      .body-wrapper {
          padding-top: 70px; /* hauteur du header */
      }
  </style>
</head>

<body>
<div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6"
     data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

  <!-- Sidebar Start -->
  <aside class="left-sidebar">
    <div>
      <div class="brand-logo d-flex align-items-center justify-content-between">
        <a href="{{ url('/dashboard') }}" class="text-nowrap logo-img">
          <img src="{{ asset('backSite/assets/images/logos/logoA.png') }}" width="200" alt="logo" />
        </a>
        <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
          <i class="ti ti-x fs-8"></i>
        </div>
      </div>

      <!-- Sidebar navigation -->
      <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
        <ul id="sidebarnav">
          <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">Tableau de bord</span></li>
          <li class="sidebar-item"><a class="sidebar-link" href="{{ url('/dashboard') }}"><i class="ti ti-layout-dashboard"></i><span class="hide-menu">Acceuil</span></a></li>
          <li class="sidebar-item"><a class="sidebar-link" href="{{ route('dashboard.users.tasks.index') }}"><i class="ti ti-checklist"></i><span class="hide-menu">Tâches</span></a></li>
          <li class="sidebar-item"><a class="sidebar-link" href="{{ route('dashboard.users.categories.index') }}"><i class="ti ti-folder"></i><span class="hide-menu">Catégories</span></a></li>
        </ul>
      </nav>
    </div>
  </aside>
  <!-- Sidebar End -->

  <!-- Main wrapper -->
  <div class="body-wrapper">

    <!-- Header Start -->
    <header class="app-header">
      <nav class="navbar navbar-expand-lg navbar-light px-3">

        <ul class="navbar-nav">
          <li class="nav-item d-block d-xl-none">
            <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
              <i class="ti ti-menu-2"></i>
            </a>
          </li>
        </ul>

        <!-- Navbar Right -->
        <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
          <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">

            <!-- Notifications -->
           

            <!-- Profil + Déconnexion -->
          <li class="nav-item dropdown">
                <a class="nav-link nav-icon-hover" href="#" id="drop2" data-bs-toggle="dropdown"
                   aria-expanded="false">
                  <img src="{{ asset('backSite/assets/images/profile/user-1.jpg') }}" alt="user"
                       width="35" height="35" class="rounded-circle">
                </a>

                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up"
                     aria-labelledby="drop2">
                  <div class="message-body">
                    <p class="dropdown-item mb-2">
                      <i class="ti ti-user fs-6"></i>
                      {{ Auth::user()->name ?? 'Utilisateur' }}
                    </p>

                     <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-mail fs-6"></i>
                      <p class="mb-0 fs-3">Profile</p>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                      @csrf
                      <button type="submit" class="btn btn-outline-primary mx-3 mt-2 d-block">
                        <i class="ti ti-logout fs-6"></i> Déconnexion
                      </button>
                    </form>
                  </div>
                </div>
          </li>


          </ul>
        </div>

      </nav>
    </header>
    <!-- Header End -->

    <!-- Content -->
    @yield('content')

  </div>
  <!-- End Body Wrapper -->

  <!-- Scripts -->
  <script src="{{ asset('backSite/assets/libs/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('backSite/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('backSite/assets/js/sidebarmenu.js') }}"></script>
  <script src="{{ asset('backSite/assets/js/app.min.js') }}"></script>
  <script src="{{ asset('backSite/assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
  <script src="{{ asset('backSite/assets/libs/simplebar/dist/simplebar.js') }}"></script>
  <script src="{{ asset('backSite/assets/js/dashboard.js') }}"></script>

  <!-- Laravel Echo pour notifications temps réel -->
  <script>
    window.Echo.private('user.{{ auth()->id() }}')
      .listen('TaskNotificationEvent', (e) => {
        const dropdown = document.querySelector('#notificationDropdown + .dropdown-menu');
        const item = document.createElement('li');
        item.innerHTML = `
          <a class="dropdown-item d-flex align-items-start gap-2" href="javascript:void(0)">
            <div>
              <i class="ti ${e.notification.type === 'success' ? 'ti-check text-success' : 'ti-alert-triangle text-warning'} fs-5"></i>
            </div>
            <div class="flex-grow-1">
              <p class="mb-1">${e.notification.message}</p>
              <small class="text-muted">Maintenant</small>
            </div>
          </a>
        `;
        dropdown.prepend(item);
      });
  </script>

</body>
</html>
