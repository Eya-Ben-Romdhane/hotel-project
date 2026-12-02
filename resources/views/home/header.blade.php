<style type="text/css">
  .header .nav-link {
    color: #111827 !important;
    font-weight: 600;
    padding: 8px 14px !important;
    white-space: nowrap;
  }

  .header .nav-link:hover,
  .header .nav-item.active .nav-link {
    color: #e63946 !important;
  }

  .header #navbarsExample04 {
    display: flex !important;
    visibility: visible !important;
    opacity: 1 !important;
    height: auto !important;
  }

  .header .navbar-nav {
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: wrap;
    margin-left: auto;
    align-items: center;
    gap: 8px;
  }

  @media (max-width: 767px) {
    .header #navbarsExample04 {
      display: block !important;
    }

    .header .navbar-nav {
      flex-direction: column !important;
      align-items: flex-start;
    }
  }
</style>

<!-- header inner -->
<div class="header">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-xl-3 col-lg-3 col-md-3 col-sm-4 col logo_section">
        <div class="full">
          <div class="center-desk">
            <div class="logo">
              <a href="{{ url('/') }}"><img src="{{ asset('images/logo.png') }}" alt="KETO" /></a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-9 col-lg-9 col-md-9 col-sm-8">
        <nav class="navigation navbar navbar-expand-md navbar-light">
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample04" aria-controls="navbarsExample04" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse show" id="navbarsExample04">
            <ul class="navbar-nav ml-auto">
              <li class="nav-item active">
                <a class="nav-link" href="{{ url('/') }}">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{ url('/#about') }}">About</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{ url('/#room') }}">Our room</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{ url('/#gallery') }}">Gallery</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{ url('/#contact') }}">Contact Us</a>
              </li>

              @if (Route::has('login'))
                @auth
                  <li class="nav-item">
                    <a class="nav-link" href="{{ Route::has('profile.show') ? route('profile.show') : url('/user/profile') }}">
                      {{ Auth::user()->name }}
                    </a>
                  </li>
                  <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                      @csrf
                      <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                    </form>
                  </li>
                @else
                  <li class="nav-item" style="padding-right: 8px;">
                    <a class="btn btn-success btn-sm" href="{{ url('login') }}">Login</a>
                  </li>
                  @if (Route::has('register'))
                    <li class="nav-item">
                      <a class="btn btn-primary btn-sm" href="{{ url('register') }}">Register</a>
                    </li>
                  @endif
                @endauth
              @endif
            </ul>
          </div>
        </nav>
      </div>
    </div>
  </div>
</div>