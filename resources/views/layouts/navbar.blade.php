<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow-sm">

  <!-- Sidebar Toggle (Topbar) -->
  <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle me-3" type="button">
    <i class="fa fa-bars"></i>
  </button>

  <!-- Topbar Navbar -->
  <ul class="navbar-nav ms-auto align-items-center">

    <li class="nav-item d-none d-sm-block">
      <div class="topbar-divider"></div>
    </li>

    <!-- User Info -->
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="userDropdown"
         data-bs-toggle="dropdown" aria-expanded="false">
        <span class="d-none d-lg-inline text-dark small text-end">
          {{ auth()->user()->name }}<br>
          <small class="text-muted">{{ auth()->user()->role_label }}</small>
        </span>
        <img class="img-profile rounded-circle"
             src="{{ asset(auth()->user()->profile_photo_url) }}"
             alt="Profile Image"
             style="width: 40px; height: 40px; object-fit: cover;">
      </a>

      <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" aria-labelledby="userDropdown">
        <li>
          <a class="dropdown-item" href="{{ route('users.show', auth()->user()->id) }}">
            <i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i> Profile
          </a>
        </li>
        <li>
          <a class="dropdown-item" href="{{ route('users.edit', auth()->user()->id) }}">
            <i class="fas fa-cogs fa-sm fa-fw me-2 text-gray-400"></i> Settings
          </a>
        </li>
        <li>
          <a class="dropdown-item" href="{{ route('activity.logs') }}">
            <i class="fas fa-list fa-sm fa-fw me-2 text-gray-400"></i> Activity Log
          </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="dropdown-item" type="submit">
              <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i> Logout
            </button>
          </form>
        </li>
      </ul>
    </li>

  </ul>
</nav>
