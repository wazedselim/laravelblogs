<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
      <a href="index.html" class="app-brand-link">
        <span class="app-brand-logo demo">
          <span class="text-primary">
            <img width="100px" src="{{ asset('storage/'.get_settings()->logo)}}" alt="">
          </span>
        </span>
        {{-- <span class="app-brand-text demo menu-text fw-bold ms-2">Sneat</span> --}}
      </a>

      <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
        <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>
      </a>
    </div>

    <div class="menu-divider mt-0"></div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

      <li class="menu-item {{ set_active('admin.dashboard') }}">
        <a href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home-smile"></i>
          <div class="text-truncate" data-i18n="Basic">Dashboard</div>
        </a>
      </li>

      @if (Auth::user()->role === 'admin')

      <li class="menu-item {{ set_active('admin.settings') }}">
        <a href="{{ route('admin.settings') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-cog"></i>
          <div class="text-truncate" data-i18n="Basic">Settings</div>
        </a>
      </li>

      <li class="menu-item {{ set_active('admin.users') }}">
        <a href="{{ route('admin.users') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-user"></i>
          <div class="text-truncate" data-i18n="Basic">Users</div>
        </a>
      </li>

      <li class="menu-item {{ set_active('categories.*') }}">
        <a href="{{ route('categories.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-folder"></i>
          <div class="text-truncate" data-i18n="Basic">Categories</div>
        </a>
      </li>

      <li class="menu-item {{ set_active('admin.posts') }}">
        <a href="javascript:void(0)" class="menu-link menu-toggle">
          <i class="menu-icon tf-icons bx bx-news"></i>
          <div class="text-truncate" data-i18n="User interface">Posts</div>
        </a>
        <ul class="menu-sub">
          <li class="menu-item">
            <a href="{{ route('admin.posts') }}" class="menu-link {{ set_active('admin.posts') == 'active' ? 'open' : '' }}">
              <div class="text-truncate" data-i18n="Accordion">All Posts</div>
            </a>
          </li>
          <li class="menu-item {{ set_active('posts.create') == 'active' ? 'open' : '' }}">
            <a href="{{ route('posts.create') }}" class="menu-link">
              <div class="text-truncate" data-i18n="Alerts">Create New</div>
            </a>
          </li>
        </ul>
      </li>

      <li class="menu-item">
        <a href="{{ route('comments') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-chat"></i>
          <div class="text-truncate" data-i18n="Basic">Comments</div>
        </a>
      </li>
      @endif










      <!-- User menus -->

      @if (Auth::user()->role === 'user')
      <li class="menu-item {{ set_active('user.profile') }}">
        <a href="{{ route('users.profile') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-user"></i>
          <div class="text-truncate" data-i18n="Basic">Profile</div>
        </a>
      </li>

      <li class="menu-item">
        <a href="{{ route('users.posts') }}" class="menu-link menu-toggle">
          <i class="menu-icon tf-icons bx bx-news"></i>
          <div class="text-truncate" data-i18n="User interface">Posts</div>
        </a>
        <ul class="menu-sub">
          <li class="menu-item">
            <a href="{{ route('users.posts') }}" class="menu-link">
              <div class="text-truncate" data-i18n="Accordion">All Posts</div>
            </a>
          </li>
          <li class="menu-item">
            <a href="{{ route('posts.create') }}" class="menu-link">
              <div class="text-truncate" data-i18n="Alerts">Create New</div>
            </a>
          </li>
        </ul>
      </li>

      <li class="menu-item">
        <a href="{{ route('comments') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-chat"></i>
          <div class="text-truncate" data-i18n="Basic">Comments</div>
        </a>
      </li>

      <li class="menu-item">
        <a href="{{ route('admin.dashboard') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-bookmark"></i>
          <div class="text-truncate" data-i18n="Basic">Bookmarks</div>
        </a>
      </li>
      @endif

      <li class="menu-item">
        <a href="{{ route('logout') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-power-off"></i>
          <div class="text-truncate" data-i18n="Basic">Logout</div>
        </a>
      </li>
    </ul>
  </aside>
  <!-- / Menu -->
