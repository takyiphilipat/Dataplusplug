<!-- Mobile Bottom Navigation Widget -->
<!-- Add this before closing </body> tag or create as ui/mobile-nav-widget.blade.php -->

<nav class="mobile-bottom-nav">

    <a href="{{ route('home') }}"
       class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
        <i class="fas fa-home"></i>
        <span>Home</span>
    </a>

    <a href="{{ route('search') }}"
       class="nav-item {{ request()->routeIs('orders') ? 'active' : '' }}">
        <i class="fas fa-box"></i>
        <span>Orders</span>
    </a>


    <a href="{{ route('contact') }}"
       class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
        <i class="fas fa-headset"></i>
        <span>Contact</span>
    </a>

    @guest
     <a href="{{ route('login') }}"
   class="nav-item {{ request()->routeIs('login') ? 'active' : '' }}">
   <i class="fas fa-user-tie"></i>
   <span>Be Agent</span>
</a>

    @endguest

   @auth
<a href="{{ route('profile.edit') }}"
   class="nav-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
    @if(Auth::user()->avatar)
        <img src="{{ asset('images/avatars/' . Auth::user()->avatar) }}"
             style="width:24px;height:24px;border-radius:50%;object-fit:cover;border:2px solid #3b82f6;">
    @else
        <div style="width:24px;height:24px;border-radius:50%;background:#3b82f6;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:11px;">
            {{ strtoupper(substr(Auth::user()->first_name ?? Auth::user()->name, 0, 1)) }}
        </div>
    @endif
    <span>Account</span>
</a>

<a href="#"
   class="nav-item"
   onclick="event.preventDefault(); document.getElementById('mobile-logout-form').submit();">
    <i class="fas fa-sign-out-alt"></i>
    <span>Logout</span>
</a>

<form id="mobile-logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
</form>
@endauth

</nav>


<style>
/* ===================================
   MOBILE BOTTOM NAVIGATION
   =================================== */

.mobile-bottom-nav {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: #ffffff;
    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
    display: none;
    justify-content: space-around;
    align-items: center;
    padding: 8px 0 12px;
    z-index: 1000;
    border-top: 1px solid #e5e7eb;
}

/* Show only on mobile devices */
@media (max-width: 991px) {
    .mobile-bottom-nav {
        display: flex;
    }

    /* Add padding to body to prevent content from being hidden behind nav */
    body {
        padding-bottom: 70px;
    }
}

.mobile-bottom-nav .nav-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: #6b7280;
    transition: all 0.3s ease;
    padding: 8px 12px;
    border-radius: 12px;
    min-width: 70px;
    position: relative;
}

.mobile-bottom-nav .nav-item i {
    font-size: 22px;
    margin-bottom: 4px;
    transition: all 0.3s ease;
}

.mobile-bottom-nav .nav-item span {
    font-size: 11px;
    font-weight: 500;
    margin-top: 2px;
    transition: all 0.3s ease;
}

/* Active state - Blue color */
.mobile-bottom-nav .nav-item.active {
    color: #2563eb;
}

.mobile-bottom-nav .nav-item.active i {
    color: #2563eb;
    transform: scale(1.1);
}

.mobile-bottom-nav .nav-item.active span {
    color: #2563eb;
    font-weight: 600;
}

/* Hover effect for non-active items */
.mobile-bottom-nav .nav-item:not(.active):hover {
    color: #374151;
    background: #f3f4f6;
}

/* Cart badge wrapper */
.cart-badge-wrapper {
    position: relative;
    display: inline-block;
}

.cart-count {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #ef4444;
    color: white;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 10px;
    min-width: 18px;
    text-align: center;
    border: 2px solid #ffffff;
}

/* Active state with badge */
.mobile-bottom-nav .nav-item.active .cart-count {
    background: #2563eb;
}

/* Smooth animations */
@keyframes bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-4px);
    }
}

.mobile-bottom-nav .nav-item.active i {
    animation: bounce 0.6s ease;
}

/* Extra small devices adjustments */
@media (max-width: 375px) {
    .mobile-bottom-nav .nav-item {
        min-width: 60px;
        padding: 6px 8px;
    }

    .mobile-bottom-nav .nav-item i {
        font-size: 20px;
    }

    .mobile-bottom-nav .nav-item span {
        font-size: 10px;
    }
}

/* Larger mobile devices */
@media (min-width: 576px) and (max-width: 991px) {
    .mobile-bottom-nav .nav-item {
        min-width: 80px;
        padding: 10px 15px;
    }

    .mobile-bottom-nav .nav-item i {
        font-size: 24px;
    }

    .mobile-bottom-nav .nav-item span {
        font-size: 12px;
    }
}

/* Safe area for devices with notch (iPhone X and above) */
@supports (padding-bottom: env(safe-area-inset-bottom)) {
    .mobile-bottom-nav {
        padding-bottom: calc(12px + env(safe-area-inset-bottom));
    }

    @media (max-width: 991px) {
        body {
            padding-bottom: calc(70px + env(safe-area-inset-bottom));
        }
    }
}

</style>

<!-- Optional: JavaScript to add active class based on current page -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get current page URL
    const currentUrl = window.location.href;

    // Get all nav items
    const navItems = document.querySelectorAll('.mobile-bottom-nav .nav-item');

    navItems.forEach(item => {
        // Remove active class from all
        item.classList.remove('active');

        // Add active class to matching URL
        if (item.href === currentUrl) {
            item.classList.add('active');
        }
    });

    // Optional: Add haptic feedback on tap (for mobile devices)
    navItems.forEach(item => {
        item.addEventListener('click', function() {
            if (navigator.vibrate) {
                navigator.vibrate(10);
            }
        });
    });
});
</script>
