@php
    $ref = session('referral_code');
    $agent = $agent ?? null;

    if (!$agent && $ref) {
        $agent = \App\Models\Agent::where('referral_code', $ref)
            ->where('is_active', true)
            ->first();
    }

    $homeUrl    = $ref ? route('agent.referral', $ref) : route('home');
    $contactUrl = $ref ? route('agent.contact', $ref)  : route('contact');
    $searchUrl  = $ref ? route('agent.search', $ref)   : route('search');
@endphp

<nav class="site-nav" style="position: fixed; top: 0; left: 0; width: 100%; z-index: 1000">
  <div class="container ">
    <div class="menu-bg-wrap">
      <div class="site-navigation d-flex align-items-center justify-content-between">

        {{-- LOGO + GREETING --}}
        <a href="{{ $homeUrl }}" class="logo m-0 d-flex align-items-center text-decoration-none">
            <div class="logo-wrap">
                @if($agent && $agent->user->avatar)
                    <img src="{{ asset('images/avatars/' . $agent->user->avatar) }}" alt="Agent Avatar">
                @else
                    <img src="{{ asset('assets/images/logo.jpeg') }}" alt="vjaydataplus">
                @endif
            </div>

            <div class="greeting-stack">
                <span id="vjay-time-msg" class="text-top"></span>
                <span class="text-bottom">
                    {{ $agent->referral_code ?? 'VJAYDATAPLUS' }}
                </span>
            </div>
        </a>

        {{-- DESKTOP MENU ONLY - no hamburger --}}
        <ul class="d-none d-lg-inline-block text-start site-menu float-end m-0 list-unstyled d-flex align-items-center gap-3">

          <li class="{{ request()->routeIs('home', 'agent.referral') ? 'active' : '' }}">
            <a href="{{ $homeUrl }}">Home</a>
          </li>

          <li class="{{ request()->routeIs('contact', 'agent.contact') ? 'active' : '' }}">
            <a href="{{ $contactUrl }}">Contact Us</a>
          </li>

          <li class="{{ request()->routeIs('search', 'agent.search') ? 'active' : '' }}">
            <a href="{{ $searchUrl }}">
                <i class="fas fa-box me-1"></i>Orders
            </a>
          </li>
          @auth
<li>
    <a href="{{ route('profile.edit') }}" title="My Account">
        @if(Auth::user()->avatar)
            <img src="{{ asset('images/avatars/' . Auth::user()->avatar) }}"
                 alt="avatar"
                 style="width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid #3b82f6;">
        @else
            <div style="width:32px;height:32px;border-radius:50%;background:#3b82f6;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;">
                {{ strtoupper(substr(Auth::user()->first_name ?? Auth::user()->name, 0, 1)) }}
            </div>
        @endif
    </a>
</li>
<li>
    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="fas fa-sign-out-alt me-1"></i>Logout
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
</li>
@endauth

@guest
<li>
    <a href="{{ route('login') }}">
        <i class="fas fa-user-tie me-1"></i>Be Agent
    </a>
</li>
@endguest

        </ul>
        {{-- NO hamburger button at all --}}

      </div>
    </div>
  </div>
</nav>


<style>
/* 1. Square Icon Styling */
.logo-wrap {
    height: 48px;              /* Slightly larger height */
    width: 48px;               /* Force equal width for square */
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-radius: 4px;        /* Sharp square with tiny corner smoothing */
    background: #fff;
    flex-shrink: 0;
}

.logo-wrap img {
    height: 100%;
    width: 100%;
    object-fit: cover;         /* Fills the square without stretching */
}

/* 2. Stacking the Text */
.greeting-stack {
    display: flex;
    flex-direction: column;    /* Top and Bottom layout */
    margin-left: 12px;
    line-height: 1.1;          /* Keeps lines close together */
}

/* 3. BIG Text Styling */
.text-top {
    color: #ffffff !important;
    font-weight: 900;
    font-size: 0.8rem;         /* Slightly smaller for the "Morning/Afternoon" */
    text-transform: uppercase;
    white-space: nowrap;
}

.text-bottom {
    color: #ffffff !important;
    font-weight: 900;
    font-size: 1.4rem;         /* BIG Name/Referral Code */
    text-transform: uppercase;
    white-space: nowrap;
    letter-spacing: -0.5px;
}

/* 4. Responsive (Mobile) */
@media (max-width: 991px) {
    .logo-wrap { height: 38px; width: 38px; }
    .text-top { font-size: 0.7rem; }
    .text-bottom { font-size: 1rem; }
}
</style>

<script>
(function() {
    function setVjayGreeting() {
        const target = document.getElementById('vjay-time-msg');
        if (!target) return;

        const hour = new Date().getHours();
        let greeting = "";

        if (hour >= 5 && hour < 12) {
            greeting = "Good Morning";
        } else if (hour >= 12 && hour < 17) {
            greeting = "Good Afternoon";
        } else {
            greeting = "Good Evening";
        }

        target.textContent = greeting;
    }

    document.addEventListener('DOMContentLoaded', setVjayGreeting);
    setVjayGreeting();
})();
</script>




