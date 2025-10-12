<aside id="customSidebar" class="bg-white border-end shadow-sm position-fixed" style="width: 260px; min-height: 100vh; top: 0; left: 0; z-index: 1030;">

  {{-- 🌟 Brand --}}
  <div class="d-flex align-items-center px-3 py-3 border-bottom">
    <img src="{{ asset('images/logo.svg') }}" alt="Logo" style="height: 36px;">
    <span class="ms-2 fw-bold text-dark text-uppercase fs-6">Product Inventory</span>
  </div>

  {{-- 📊 Navigation --}}
  <ul class="nav flex-column mt-3 px-2" id="sidebarAccordion">

    {{-- Dashboard --}}
    <li class="nav-item mb-1">
      <a href="{{ route('dashboard') }}" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded {{ request()->routeIs('dashboard') ? 'bg-light fw-semibold shadow-sm' : 'text-dark' }}">
        <i class="fas fa-home text-primary"></i>
        <span>Dashboard</span>
      </a>
    </li>

    {{-- Activity Logs --}}
    <li class="nav-item mb-1">
      <a href="{{ route('activity.logs') }}" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded {{ request()->routeIs('activity.logs') ? 'bg-light fw-semibold shadow-sm' : 'text-dark' }}">
        <i class="fas fa-clipboard-list text-primary"></i>
        <span>Activity Logs</span>
      </a>
    </li>

    {{-- Collapsible Section Template --}}
    @php
      $sections = [
        ['key' => 'inventory', 'icon' => 'fa-tags', 'label' => 'Add Items', 'routes' => ['categories.*', 'brands.*', 'models.*'], 'items' => [
          ['route' => 'categories.index', 'label' => 'Categories'],
          ['route' => 'brands.index', 'label' => 'Brands'],
          ['route' => 'models.index', 'label' => 'Models'],
        ]],
        ['key' => 'product', 'icon' => 'fa-box-open', 'label' => 'Product', 'routes' => ['products.*'], 'items' => [
          ['route' => 'products.index', 'label' => 'Products'],
          ['route' => 'products.create', 'label' => 'Add Product'],
        ]],
        ['key' => 'maintenance', 'icon' => 'fa-tools', 'label' => 'Maintenance', 'routes' => ['maintenance.*'], 'items' => [
          ['route' => 'maintenance.index', 'label' => 'Logs'],
          ['route' => 'maintenance.create', 'label' => 'Add Maintenance'],
        ]],
        ['key' => 'warranty', 'icon' => 'fa-shield-alt', 'label' => 'Warranty', 'routes' => ['warranties.*'], 'items' => [
          ['route' => 'warranties.index', 'label' => 'Status'],
        ]],
        ['key' => 'settings', 'icon' => 'fa-cogs', 'label' => 'Settings', 'routes' => ['users.*', 'users.show'], 'items' => [
          ['route' => 'users.index', 'label' => 'User Management', 'condition' => auth()->user()->isSuperadmin()],
          ['route' => 'users.show', 'label' => 'Profile', 'params' => [auth()->user()->id]],
        ]],
      ];
    @endphp

    @foreach ($sections as $section)
      @php
        $active = request()->routeIs(...$section['routes']);
        $collapseId = 'collapse' . ucfirst($section['key']);
      @endphp
      <li class="nav-item mb-1">
        <a class="nav-link d-flex justify-content-between align-items-center px-3 py-2 rounded {{ $active ? 'bg-light fw-semibold shadow-sm' : 'text-dark collapsed' }}"
           data-bs-toggle="collapse"
           href="#{{ $collapseId }}"
           role="button"
           aria-expanded="{{ $active ? 'true' : 'false' }}"
           aria-controls="{{ $collapseId }}">
          <span><i class="fas {{ $section['icon'] }} text-primary me-2"></i> {{ $section['label'] }}</span>
          <i class="fas fa-chevron-down small"></i>
        </a>
        <div class="collapse {{ $active ? 'show' : '' }}" id="{{ $collapseId }}" data-bs-parent="#sidebarAccordion">
          <ul class="nav flex-column ms-4 mt-2">
            @foreach ($section['items'] as $item)
              @if (!isset($item['condition']) || $item['condition'])
                <li>
                  <a href="{{ route($item['route'], $item['params'] ?? []) }}" class="nav-link text-dark py-1">
                    <i class="fas fa-angle-right text-info me-2"></i> {{ $item['label'] }}
                  </a>
                </li>
              @endif
            @endforeach
          </ul>
        </div>
      </li>
    @endforeach
  </ul>

  {{-- 👤 Footer --}}
  <div class="mt-auto px-3 py-3 border-top text-center small text-muted">
    Logged in as <strong>{{ auth()->user()->name }}</strong><br>
    <span class="text-secondary">{{ auth()->user()->role_label }}</span>
  </div>
</aside>
