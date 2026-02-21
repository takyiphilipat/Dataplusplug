<nav class="site-nav">
  <div class="container">
    <div class="menu-bg-wrap">
      <div class="site-navigation d-flex align-items-center justify-content-between">

        <a href="{{ route('home') }}" class="logo m-0 d-flex align-items-center text-decoration-none">
          <div class="logo-wrap">
            @if(isset($agent) && $agent->user->avatar)
              <img src="{{ asset('images/avatars/' . $agent->user->avatar) }}"
                   alt="Agent Avatar"
                   class="agent-avatar-square">
            @else
              <img src="{{ asset('assets/images/logo.png') }}" alt="Logo">
            @endif
          </div>

          <div class="greeting-stack">
            <span id="vjay-time-msg" class="text-top"></span>
            <span class="text-bottom">{{ $agent->referral_code ?? 'VJAYDATAPLUS' }}</span>
          </div>
        </a>

        <ul class="js-clone-nav d-none d-lg-inline-block text-start site-menu m-0">
          <li class="{{ request()->routeIs('home') ? 'active' : '' }}"><a href="{{ route('home') }}">Home</a></li>
          <li class="{{ request()->routeIs('contact') ? 'active' : '' }}"><a href="{{ route('contact') }}">Contact Us</a></li>
          <li class="nav-item"><a href="{{ route('search') }}"><i class="fas fa-box"></i> <span>Orders</span></a></li>

          @guest
          <li class="nav-item"><a href="{{ route('login') }}"><i class="fas fa-user-tie"></i> <span>Be Agent</span></a></li>
          @endguest

          @auth
          <li>
            <a href="#" onclick="event.preventDefault(); document.getElementById('nav-logout').submit();">
              <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
            <form id="nav-logout" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
          </li>
          @endauth
        </ul>

        <a href="#" class="burger light site-menu-toggle js-menu-toggle d-inline-block d-lg-none" data-toggle="collapse" data-target="#main-navbar">
          <span></span>
        </a>

      </div>
    </div>
  </div>
</nav>

<style>
/* Square Avatar/Logo Container */
.logo-wrap {
    height: 45px;
    width: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 1.5px solid #000; /* Optional: makes the square pop */
    border-radius: 4px; /* Crisp square with slight smoothing */
    background: #fff;
}

.logo-wrap img {
    height: 100%;
    width: 100%;
    object-fit: cover;
}

/* The Stacked Text Container */
.greeting-stack {
    display: flex;
    flex-direction: column; /* Puts name BELOW greeting */
    margin-left: 12px;
    line-height: 1.1;
}

/* BIG Greeting (Top Line) */
.text-top {
    color: #000000 !important;
    font-weight: 800;
    font-size: 1.2rem;
    text-transform: uppercase;
    white-space: nowrap;
}

/* BIG Name/Referral (Bottom Line) */
.text-bottom {
    color: #000000 !important;
    font-weight: 900;
    font-size: 1.4rem; /* Even bigger for the name */
    text-transform: uppercase;
    white-space: nowrap;
}

/* Prevent mobile distortion */
@media (max-width: 991px) {
    .text-top { font-size: 0.8rem; }
    .text-bottom { font-size: 0.9rem; }
    .logo-wrap { height: 35px; width: 35px; }
}
</style>

<script>
(function() {
    function updateNavGreeting() {
        const target = document.getElementById('vjay-time-msg');
        if (!target) return;

        const hour = new Date().getHours();
        let msg = "";

        if (hour >= 5 && hour < 12) msg = "Good Morning";
        else if (hour >= 12 && hour < 17) msg = "Good Afternoon";
        else msg = "Good Evening";

        target.textContent = msg;
    }
    document.addEventListener('DOMContentLoaded', updateNavGreeting);
    updateNavGreeting();
})();
</script>
