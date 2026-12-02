<nav id="sidebar">
  <!-- Sidebar Header-->
  <div class="sidebar-header d-flex align-items-center">
    <div class="avatar">
      <img
        src="{{ asset('admin/img/avatar-6.jpg') }}"
        alt="{{ Auth::user()->name ?? 'Admin' }}"
        class="img-fluid rounded-circle"
      >
    </div>
    <div class="title">
      <h1 class="h5">{{ Auth::user()->name ?? 'Admin' }}</h1>
      <p>Administrateur</p>
    </div>
  </div>

  <!-- Sidebar Navigation Menus-->
  <span class="heading">Main</span>
  <ul class="list-unstyled">
    <li class="{{ request()->is('home') ? 'active' : '' }}">
      <a href="{{ url('home') }}">
        <i class="icon-home"></i>Home
      </a>
    </li>

    <li class="{{ request()->is('create_room') || request()->is('view_room') ? 'active' : '' }}">
      <a
        href="#hotelRoomsDropdown"
        aria-expanded="{{ request()->is('create_room') || request()->is('view_room') ? 'true' : 'false' }}"
        data-toggle="collapse"
      >
        <i class="icon-windows"></i>Hotel Rooms
      </a>
      <ul
        id="hotelRoomsDropdown"
        class="collapse list-unstyled {{ request()->is('create_room') || request()->is('view_room') ? 'show' : '' }}"
        style="visibility: visible;"
      >
        <li class="{{ request()->is('create_room') ? 'active' : '' }}">
          <a href="{{ url('create_room') }}">
            <i class="icon-padnote"></i>Add Rooms
          </a>
        </li>
        <li class="{{ request()->is('view_room') ? 'active' : '' }}">
          <a href="{{ url('view_room') }}">
            <i class="icon-grid"></i>View Rooms
          </a>
        </li>
      </ul>
    </li>

    <li class="{{ request()->is('bookings') ? 'active' : '' }}">
      <a href="{{ url('bookings') }}">
        <i class="icon-windows"></i>Bookings
      </a>
    </li>
  </ul>
</nav>