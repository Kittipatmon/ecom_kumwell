@php
    $theme = $theme ?? 'dark';
    $isDark = $theme === 'dark';

    // Header styling
    $headerClass = $isDark 
        ? 'absolute top-0 left-0 right-0 z-50 transition-all duration-300 bg-transparent'
        : 'sticky top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-sm transition-all duration-300';

    // Logo styling
    $logoClass = $isDark 
        ? 'h-9 sm:h-10 object-contain w-auto brightness-0 invert'
        : 'h-9 sm:h-10 object-contain w-auto brightness-0';

    // Menu Button (Hamburger) styling
    $menuBtnClass = $isDark
        ? 'flex md:hidden items-center justify-center p-2 text-white hover:text-brand-primary focus:outline-none z-50 transition-colors duration-300'
        : 'flex md:hidden items-center justify-center p-2 text-slate-800 hover:text-brand-primary focus:outline-none z-50 transition-colors duration-300';

    // Nav Item Base classes
    $navItemClass = 'transition-colors tracking-wide font-medium';
    $navItemActive = $isDark 
        ? 'text-white border-b-2 border-white pb-1 font-semibold tracking-wide' 
        : 'text-brand-primary border-b-2 border-brand-primary pb-1 font-semibold tracking-wide';
    $navItemInactive = $isDark 
        ? 'text-white/85 hover:text-white' 
        : 'text-slate-600 hover:text-brand-primary';

    // Button classes
    $langBtnClass = $isDark
        ? 'flex items-center gap-1.5 px-3 py-1 text-xs font-bold text-white/90 border border-white/20 hover:border-white/40 rounded transition-all duration-300'
        : 'flex items-center gap-1.5 px-3 py-1 text-xs font-bold text-slate-800 border border-slate-200 hover:border-brand-primary rounded transition-all duration-300';
    
    $loginBtnClass = $isDark
        ? 'px-5 py-2 text-xs font-bold tracking-wider text-white border border-white/40 hover:border-brand-primary hover:text-brand-primary rounded transition-all duration-300'
        : 'px-5 py-2 text-xs font-bold tracking-wider text-slate-800 border border-slate-200 hover:border-brand-primary hover:text-brand-primary rounded transition-all duration-300';
@endphp

<!-- Top Navigation -->
<header id="site-header" class="{{ $headerClass }}">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 py-5 flex items-center justify-between">
        <!-- Brand Logo (Kumwell Logo) -->
        <a href="{{ route('home') }}" class="flex items-center group" aria-label="Kumwell — หน้าแรก">
            <img src="/images/footer_logo_2x.webp" alt="Kumwell Logo" class="{{ $logoClass }}">
        </a>

        <!-- Desktop Nav Links -->
        <nav class="hidden md:flex items-center gap-6 lg:gap-8 text-sm" aria-label="เมนูหลัก">
            <a href="{{ request()->routeIs('home') ? '#hero' : route('home') }}" id="nav-home" data-translate="nav_home" class="{{ request()->routeIs('home') ? $navItemActive : $navItemInactive }} {{ $navItemClass }}">หน้าแรก</a>
            <a href="{{ request()->routeIs('home') ? '#products' : route('home') . '#products' }}" id="nav-products" data-translate="nav_products" class="{{ $navItemInactive }} {{ $navItemClass }}">สินค้าทั้งหมด</a>
            
            @if(Route::has('certifications.index'))
                <a href="{{ route('certifications.index') }}" id="nav-certifications" class="{{ request()->routeIs('certifications.*') ? $navItemActive : $navItemInactive }} {{ $navItemClass }}">Certifications</a>
            @endif

            <a href="{{ route('contact') }}" id="nav-contact" data-translate="nav_contact" class="{{ request()->routeIs('contact') ? $navItemActive : $navItemInactive }} {{ $navItemClass }}">ติดต่อเรา</a>
            
            <!-- Language Toggle Button -->
            <button onclick="toggleLanguage()" class="{{ $langBtnClass }}">
                <span class="lang-indicator-val">TH</span>
            </button>

            <a href="{{ route('login') }}" id="nav-login" data-translate="nav_login" class="{{ $loginBtnClass }}">เข้าสู่ระบบ</a>
        </nav>

        <!-- Mobile Hamburger Menu Button -->
        <button onclick="toggleMobileMenu()" id="mobile-menu-btn" class="{{ $menuBtnClass }}" aria-label="เปิดเมนู">
            <svg class="w-6 h-6 fill-none stroke-current" viewBox="0 0 24 24">
                <path id="menu-icon-path" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
    </div>
</header>

<!-- Mobile Navigation Drawer -->
<div id="mobile-menu" class="fixed inset-y-0 right-0 w-4/5 max-w-sm bg-brand-ink/98 backdrop-blur-lg z-[60] transform translate-x-full transition-transform duration-500 ease-in-out flex flex-col justify-between p-8 md:hidden shadow-2xl border-l border-white/10">
    <div class="flex flex-col w-full text-left">
        <!-- Mobile Menu Header -->
        <div class="flex items-center justify-between pb-6 mb-6 border-b border-white/10">
            <img src="/images/footer_logo_2x.webp" alt="Kumwell Logo" class="h-6 object-contain brightness-0 invert">
            <button onclick="toggleMobileMenu()" class="p-2 -mr-2 text-white hover:text-brand-primary transition-colors focus:outline-none" aria-label="ปิดเมนู">
                <svg class="w-6 h-6 fill-none stroke-current" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <nav class="flex flex-col gap-6 text-base w-full">
            <a href="{{ request()->routeIs('home') ? '#hero' : route('home') }}" onclick="toggleMobileMenu()" data-translate="nav_home" class="text-white/80 hover:text-white transition-colors py-2 border-b border-white/5 font-medium tracking-wide">หน้าแรก</a>
            <a href="{{ request()->routeIs('home') ? '#products' : route('home') . '#products' }}" onclick="toggleMobileMenu()" data-translate="nav_products" class="text-white/80 hover:text-white transition-colors py-2 border-b border-white/5 font-medium tracking-wide">สินค้าทั้งหมด</a>
            
            @if(Route::has('certifications.index'))
                <a href="{{ route('certifications.index') }}" onclick="toggleMobileMenu()" class="text-white/80 hover:text-white transition-colors py-2 border-b border-white/5 font-medium tracking-wide">Certifications</a>
            @endif

            <a href="{{ route('contact') }}" onclick="toggleMobileMenu()" data-translate="nav_contact" class="text-white/80 hover:text-white transition-colors py-2 border-b border-white/5 font-medium tracking-wide">ติดต่อเรา</a>
        </nav>
    </div>
    
    <div class="flex flex-col gap-4 w-full">
        <!-- Language Toggle in Mobile Menu -->
        <button onclick="toggleLanguage()" class="flex items-center justify-center gap-1.5 w-full py-3 text-sm font-bold text-white/90 border border-white/20 hover:border-white/40 rounded-xl transition-all duration-300">
            <span class="lang-indicator-val">TH</span>
        </button>
        <a href="{{ route('login') }}" onclick="toggleMobileMenu()" data-translate="nav_login" class="w-full py-3.5 text-center text-sm font-bold tracking-wider text-white border border-white/30 hover:border-brand-primary hover:text-brand-primary rounded-xl transition-all duration-300 bg-brand-primary/10">เข้าสู่ระบบ</a>
    </div>
</div>
