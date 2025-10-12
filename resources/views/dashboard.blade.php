@extends('layouts.app')

@section('title', 'Dashboard - Department of Land Record and Survey - SOCDS Project')

@section('contents')
<div class="row">
  <div class="col-md-12">

    <!-- 👋 Welcome Card -->
    <div class="card shadow-lg border-0 mb-4 animate__animated animate__fadeInUp">
      <div class="card-header bg-white border-bottom py-4 d-flex align-items-center justify-content-between">
        <h5 class="mb-0 text-primary fw-bold">👋 Welcome, {{ auth()->user()->name }}</h5>
        <span class="badge bg-gradient-info text-white fw-semibold px-3 py-2 rounded-pill shadow-sm">
          Product Inventory System
        </span>
      </div>
      <div class="card-body">
        <p class="mb-2 fs-6">
          This is your central hub for managing <strong>categories</strong>, <strong>brands</strong>, <strong>models</strong>, and <strong>products</strong> with clarity and control.
        </p>
        <p class="text-muted small mb-3">
          Use the sidebar to navigate between modules. All changes are reflected <span class="text-success fw-semibold">in real-time</span> for seamless updates.
        </p>
        <div class="d-flex gap-2 flex-wrap">
          <span class="badge bg-success text-white fw-medium rounded-pill px-3">Modular</span>
          <span class="badge bg-warning text-dark fw-medium rounded-pill px-3">Maintainable</span>
          <span class="badge bg-secondary text-white fw-medium rounded-pill px-3">Joyful UI</span>
        </div>
      </div>
    </div>

    <!-- 📦 Summary Cards -->
    <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
      @foreach($entityCounts as $label => $count)
        @php
          $routeMap = [
            'Categories' => 'categories.index',
            'Brands' => 'brands.index',
            'Models' => 'models.index',
            'Products' => 'products.index',
            'Maintenance' => 'maintenance.index',
            'Warranty' => 'warranties.index',
          ];
          $iconMap = [
            'Categories' => 'fa-tags',
            'Brands' => 'fa-industry',
            'Models' => 'fa-cubes',
            'Products' => 'fa-box-open',
            'Maintenance' => 'fa-tools',
            'Warranty' => 'fa-shield-alt',
          ];
          $route = $routeMap[$label] ?? '#';
          $icon = $iconMap[$label] ?? 'fa-box';
        @endphp

        <a href="{{ route($route) }}" class="text-decoration-none" title="View all {{ strtolower($label) }}">
          <div class="card summary-card-mini text-center px-3 py-2 animate__animated animate__fadeInUp">
            <div class="card-body p-2">
              <i class="fa {{ $icon }} text-primary mb-1" style="font-size: 1.4rem;"></i>
              <h6 class="fw-bold text-dark mb-0">{{ $count }}</h6>
              <small class="text-muted">{{ $label }}</small>
            </div>
          </div>
        </a>
      @endforeach
    </div>

    <!-- 📊 Charts Row -->
    <div class="row">
      <!-- 📊 Entity Distribution Chart -->
      <div class="col-md-6 mb-4">
        <div class="card shadow-lg border-0 h-100 animate__animated animate__fadeInUp">
          <div class="card-header bg-white border-bottom py-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-primary fw-bold">📊 Entity Distribution</h5>
            <select id="chartTypeSelector" class="form-select form-select-sm w-auto" onchange="switchChartType(this.value)">
              <option value="pie">Pie</option>
              <option value="doughnut">Doughnut</option>
              <option value="polarArea">Polar Area</option>
            </select>
          </div>
          <div class="card-body text-center">
            <div class="mx-auto" style="max-width: 360px;">
              <canvas id="entityChart" width="300" height="300" style="max-width: 100%; height: auto;"></canvas>
            </div>
            <div class="d-flex gap-2 flex-wrap justify-content-center mt-4">
              @foreach($entityCounts as $label => $count)
                <span class="badge bg-light text-dark fw-medium px-3 py-2 rounded-pill shadow-sm">
                  {{ $label }}: <strong>{{ $count }}</strong>
                </span>
              @endforeach
            </div>
          </div>
        </div>
      </div>

      <!-- 📈 Warranty Status Chart -->
      <div class="col-md-6 mb-4">
        <div class="card shadow-lg border-0 h-100 animate__animated animate__fadeInUp">
          <div class="card-header bg-white border-bottom py-4">
            <h5 class="mb-0 text-primary fw-bold">📈 Warranty Status Overview</h5>
          </div>
          <div class="card-body text-center">
            <div class="mx-auto" style="max-width: 500px;">
              <canvas id="warrantyChart" width="400" height="300" style="max-width: 100%; height: auto;"></canvas>
            </div>
            <div class="d-flex gap-2 flex-wrap justify-content-center mt-4">
              @foreach($warrantyBreakdown as $status => $count)
                @php
                  $colorMap = [
                    'Active' => 'bg-success text-white',
                    'Expiring Soon' => 'bg-warning text-dark',
                    'Expired' => 'bg-danger text-white',
                  ];
                  $badgeClass = $colorMap[$status] ?? 'bg-light text-dark';
                @endphp
                <span class="badge {{ $badgeClass }} fw-medium px-3 py-2 rounded-pill shadow-sm">
                  {{ $status }}: <strong>{{ $count }}</strong>
                </span>
              @endforeach
            </div>
            @if(array_sum($warrantyBreakdown) === 0)
              <div class="text-muted mt-3">No warranty data available.</div>
            @endif
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
