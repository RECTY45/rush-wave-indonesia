<header>
    <div class="container">
        <div class="header-left">
            <div class="hamburger" id="hamburger-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <div class="logo">{{ config('const.app_name') }}</div>
        </div>
        <nav class="desktop-nav">
            <ul>
                <li><a href="{{ route('landing.home') }}" class="{{ request()->routeIs('landing.home') ? 'active' : '' }}">Beranda</a></li>
                <li><a href="{{ route('landing.product') }}" class="{{ request()->routeIs('landing.product', 'landing.detail') ? 'active' : '' }}">Produk</a></li>
                <li><a href="{{ route('landing.support') }}" class="{{ request()->routeIs('landing.support') ? 'active' : '' }}">Dukungan</a></li>
            </ul>
        </nav>
        <div class="header-icons">
            <a href="#" class="icon-cart-link">
                <svg role="presentation" stroke-width="2" focusable="false" width="22" height="22"
                    class="icon icon-cart" viewBox="0 0 22 22">
                    <path
                        d="M11 7H3.577A2 2 0 0 0 1.64 9.497l2.051 8A2 2 0 0 0 5.63 19H16.37a2 2 0 0 0 1.937-1.503l2.052-8A2 2 0 0 0 18.422 7H11Zm0 0V1"
                        fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </a>
        </div>
    </div>
</header>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu-overlay" id="mobile-menu">
    <div class="mobile-menu-content">
        <div class="menu-header">
            <div class="logo">{{ config('const.app_name') }}</div>
            <div class="close-menu" id="close-menu-btn">&times;</div>
        </div>
        <ul class="mobile-nav-links">
            <li><a href="{{ route('landing.home') }}" class="{{ request()->routeIs('landing.home') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ route('landing.product') }}" class="{{ request()->routeIs('landing.product') ? 'active' : '' }}">Produk</a></li>
            <li><a href="{{ route('landing.support') }}" class="{{ request()->routeIs('landing.support') ? 'active' : '' }}">Dukungan</a></li>
        </ul>
    </div>
</div>
