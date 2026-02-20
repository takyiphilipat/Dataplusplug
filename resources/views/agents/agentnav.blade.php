<nav class="site-nav">
  <div class="container">
    <div class="menu-bg-wrap">
      <div class="site-navigation d-flex align-items-center justify-content-between">

        <!-- Logo / Avatar -->
        <a href="{{ route('home') }}" class="logo m-0">
          <div class="logo-wrap">
            @if(isset($agent) && $agent->user->avatar)
              <img src="{{ asset('images/avatars/' . $agent->user->avatar) }}" 
                   alt="Agent Avatar" 
                   class="rounded-circle"
                   style="height:38px;width:auto;object-fit:contain;">
            @else
              <img src="{{ asset('assets/images/logo.png') }}" 
                   alt="Logo">
            @endif
          </div>
        </a>

        <!-- Menu -->
        <ul class="js-clone-nav d-none d-lg-inline-block text-start site-menu m-0">
          <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
            <a href="{{ route('home') }}">Home</a>
          </li>
          <li class="{{ request()->routeIs('contact') ? 'active' : '' }}">
            <a href="{{ route('contact') }}">Contact Us</a>
          </li>
          <li class="nav-item {{ request()->routeIs('orders') ? 'active' : '' }}">
            <a href="#">
              <i class="fas fa-box"></i>
              <span>Orders</span>
            </a>
          </li>

          @guest
          <li class="nav-item {{ request()->routeIs('agent') ? 'active' : '' }}">
            <a href="{{ route('login') }}">
              <i class="fas fa-user-tie"></i>
              <span>Be Agent</span>
            </a>
          </li>
          @endguest

          @auth
          <li>
            <a href="#"
               class="nav-item"
               onclick="event.preventDefault(); document.getElementById('mobile-logout-form').submit();">
              <i class="fas fa-sign-out-alt"></i>
              <span>Logout</span>
            </a>
            <form id="mobile-logout-form" 
                  action="{{ route('logout') }}" 
                  method="POST" 
                  style="display: none;">
              @csrf
            </form>
          </li>
          @endauth
        </ul>

        <!-- Burger for mobile -->
        <a href="#"
           class="burger light site-menu-toggle js-menu-toggle d-inline-block d-lg-none"
           data-toggle="collapse"
           data-target="#main-navbar">
          <span></span>
        </a>

      </div>
    </div>
  </div>
</nav>

    <style>
    .logo-wrap {
    height: 38px;              /* navbar standard */
    max-width: 140px;          /* prevents oversized logos */
    display: flex;
    align-items: center;
    overflow: hidden;          /* crops ugly edges */
}

.logo-wrap img {
    height: 100%;
    width: auto;
    max-width: 100%;
    object-fit: contain;       /* no stretching */
}
.logo-wrap {
    padding: 2px 0;
}
.logo-wrap {
    max-width: 120px;
}

    </style>
