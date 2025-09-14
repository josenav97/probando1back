<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  @auth('super_admin')
    <!-- Brand Logo -->
    <a href="{{ route('super.admin.home') }}" class="brand-link">
      <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Admin Panel</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

          <li class="nav-item">
            <a href="{{ route('super.admin.home') }}" class="nav-link {{ request()->routeIs('super.admin.home') ? 'active' : '' }}">
              <i class="nav-icon fas fa-home"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('super.admin.users.index') }}" class="nav-link {{ request()->routeIs('super.admin.users.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-users"></i>
              <p>Users</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('super.admin.events.index') }}" class="nav-link {{ request()->routeIs('super.admin.events.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>Events</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('super.admin.cities.index') }}" class="nav-link {{ request()->routeIs('super.admin.cities.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-city"></i>
              <p>Cities</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('super.admin.active-gallary') }}" class="nav-link {{ request()->routeIs('super.admin.active-gallary') ? 'active' : '' }}">
              <i class="nav-icon fas fa-image"></i>
              <p>Activit Gallery</p>
            </a>
          </li>
          <li class="nav-item">
              <a href="{{ route('super.admin.event_ai_proposals.index') }}" class="nav-link {{ request()->routeIs('super.admin.event_ai_proposals.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-robot"></i>
                <p>Propuestas IA</p>
              </a>
            </li>
                        

          <li class="nav-header">Moderation</li>

          <li class="nav-item">
            <a href="{{ route('super.admin.reports.index') }}" class="nav-link {{ request()->routeIs('super.admin.reports.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-shield-alt"></i>
              <p>Reports</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('super.admin.user-reports.index') }}" class="nav-link {{ request()->routeIs('super.admin.user-reports.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-flag"></i>
              <p>User Reports</p>
            </a>
          </li>

          <li class="nav-header">Payments</li>

          <li class="nav-item">
            <a href="{{ route('super.admin.subscirption-plans.index') }}" class="nav-link {{ request()->routeIs('super.admin.subscirption-plans.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-tags"></i>
              <p>Subscription Plan</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('super.admin.subscirption-list.index') }}" class="nav-link {{ request()->routeIs('super.admin.subscirption-list.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-list"></i>
              <p>Subscription List</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('super.admin.transaction.list') }}" class="nav-link {{ request()->routeIs('super.admin.transaction.list') ? 'active' : '' }}">
              <i class="nav-icon fas fa-money-check-alt"></i>
              <p>Transaction List</p>
            </a>
          </li>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  @endauth
  @auth('admin')

        <!-- Brand Logo -->
        <a href="{{ route('admin.home') }}" class="brand-link">
            <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
                style="opacity: .8">
            <span class="brand-text font-weight-light">Sub Admin Panel</span>
        </a>
        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar user panel (optional) -->
            {{-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ Auth::user()->name}}</a>
            </div>
        </div> --}}
            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                    data-accordion="false">
                    <!-- Add icons to the links using the .nav-icon class
                    with font-awesome or any other icon font library -->
                   <li class="nav-item">
  <a href="{{ route('admin.home') }}"
     class="nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}">
    <i class="nav-icon fas fa-home"></i>
    <p>Dashboard</p>
  </a>
</li>

@can('create-user')
<li class="nav-item">
  <a href="{{ route('admin.users.index') }}"
     class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
    <i class="nav-icon fas fa-users"></i>
    <p>Users</p>
  </a>
</li>
@endcan

@can('create-project')
<li class="nav-item has-treeview">
  <a href="#" class="nav-link">
    <i class="nav-icon fas fa-briefcase"></i>
    <p>
      Projects
      <i class="fas fa-angle-left right"></i>
    </p>
  </a>
  <ul class="nav nav-treeview">
    @can('create-project')
    <li class="nav-item">
      <a href="{{ route('admin.projects.index') }}"
         class="nav-link {{ request()->routeIs('admin.projects.index') ? 'active' : '' }}">
        <i class="far fa-circle nav-icon"></i>
        <p>All Projects</p>
      </a>
    </li>
    @endcan
    @can('running-project')
    <li class="nav-item">
      <a href="{{ route('admin.projects.running') }}"
         class="nav-link {{ request()->routeIs('admin.projects.running') ? 'active' : '' }}">
        <i class="far fa-circle nav-icon"></i>
        <p>Running Projects</p>
      </a>
    </li>
    @endcan
    @can('panding-project')
    <li class="nav-item">
      <a href="{{ route('admin.projects.panding') }}"
         class="nav-link {{ request()->routeIs('admin.projects.panding') ? 'active' : '' }}">
        <i class="far fa-circle nav-icon"></i>
        <p>Pending Projects</p>
      </a>
    </li>
    @endcan
    @can('complete-project')
    <li class="nav-item">
      <a href="{{ route('admin.projects.complete') }}"
         class="nav-link {{ request()->routeIs('admin.projects.complete') ? 'active' : '' }}">
        <i class="far fa-circle nav-icon"></i>
        <p>Complete Projects</p>
      </a>
    </li>
    @endcan
  </ul>
</li>
@endcan

@can('all-milestone')
<li class="nav-item">
  <a href="{{ route('admin.milestones.index') }}"
     class="nav-link {{ request()->routeIs('admin.milestones.*') ? 'active' : '' }}">
    <i class="nav-icon fas fa-flag-checkered"></i>
    <p>Milestones</p>
  </a>
</li>
@endcan

@can('all-payment-details')
<li class="nav-item">
  <a href="{{ route('admin.payment-detail.index') }}"
     class="nav-link {{ request()->routeIs('admin.payment-detail.*') ? 'active' : '' }}">
    <i class="nav-icon fas fa-money-check-alt"></i>
    <p>Payment Status</p>
  </a>
</li>
@endcan

{{-- NUEVOS ÍCONOS PARA REPORTES --}}
<li class="nav-item">
  <a href="{{ route('super.admin.reports.index') }}"
     class="nav-link {{ request()->routeIs('super.admin.reports.*') ? 'active' : '' }}">
    <i class="nav-icon fas fa-shield-alt"></i>
    <p>Reports</p>
  </a>
</li>

<li class="nav-item">
  <a href="{{ route('super.admin.user-reports.index') }}"
     class="nav-link {{ request()->routeIs('super.admin.user-reports.*') ? 'active' : '' }}">
    <i class="nav-icon fas fa-flag"></i>
    <p>User Reports</p>
  </a>
</li>
 --}}
                </ul>
            </nav>
            <!-- /.sidebar-menu -->
        </div>
        <!-- /.sidebar -->
    @endauth
</aside>
