<style>
    .main-nav {
        background: linear-gradient(135deg, #0f172a, #1e3a8a);
        border-bottom: none;
        box-shadow: 0 2px 16px rgba(0,0,0,0.3);
        position: sticky;
        top: 0;
        z-index: 100;
    }
    .nav-logo-wrapper { display: flex; align-items: center; gap: 10px; text-decoration: none; }
    .nav-logo-icon { width: 36px; height: 36px; background: white; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 18px; box-shadow: 0 2px 8px rgba(0,0,0,0.2); }
    .nav-logo-text { font-size: 17px; font-weight: 900; color: white; line-height: 1.1; }
    .nav-logo-sub { font-size: 10px; color: rgba(255,255,255,0.55); font-weight: 400; }
    .nav-links { display: flex; align-items: center; gap: 4px; margin-right: 24px; }
    .nav-link-item { display: flex; align-items: center; gap: 7px; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; color: rgba(255,255,255,0.75); text-decoration: none; transition: all 0.2s ease; white-space: nowrap; }
    .nav-link-item:hover { background: rgba(255,255,255,0.12); color: white; }
    .nav-link-item.active { background: rgba(255,255,255,0.18); color: white; }
    .nav-link-item i { font-size: 13px; opacity: 0.85; }
    .nav-right { display: flex; align-items: center; gap: 10px; }
    .nav-user-btn { display: flex; align-items: center; gap: 8px; padding: 7px 14px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 10px; color: white; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
    .nav-user-btn:hover { background: rgba(255,255,255,0.18); }
    .nav-user-btn i { font-size: 15px; opacity: 0.8; }
    .nav-hamburger { display: none; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 8px 10px; cursor: pointer; color: white; }

    /* Language Switch */
    .lang-switch { display: flex; gap: 3px; background: rgba(255,255,255,0.1); border-radius: 8px; padding: 3px; }
    .lang-btn { padding: 5px 11px; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none; transition: all 0.2s; color: rgba(255,255,255,0.65); }
    .lang-btn.active { background: white; color: #1e40af; }
    .lang-btn:hover:not(.active) { color: white; background: rgba(255,255,255,0.15); }

    /* Gender Switch */
    .gender-btn { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 6px 12px; cursor: pointer; color: white; font-size: 14px; transition: all 0.2s; }
    .gender-btn:hover { background: rgba(255,255,255,0.2); }

    /* Dropdown */
    .nav-dropdown-content { background: white; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.15); border: 1px solid #e5e7eb; overflow: hidden; min-width: 190px; }
    .nav-dropdown-content a, .nav-dropdown-content button { display: flex; align-items: center; gap: 10px; padding: 10px 16px; font-size: 13px; font-weight: 500; color: #374151; text-decoration: none; transition: background 0.15s; width: 100%; text-align: right; background: none; border: none; cursor: pointer; }
    .nav-dropdown-content a:hover, .nav-dropdown-content button:hover { background: #f3f4f6; color: #1e40af; }
    .nav-dropdown-content a i, .nav-dropdown-content button i { color: #6b7280; width: 16px; text-align: center; }
    .nav-dropdown-divider { height: 1px; background: #f3f4f6; margin: 4px 0; }

    /* Mobile */
    .mobile-menu { background: #0f172a; border-top: 1px solid rgba(255,255,255,0.1); padding: 12px 16px; }
    .mobile-nav-link { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 8px; font-size: 14px; font-weight: 600; color: rgba(255,255,255,0.75); text-decoration: none; transition: all 0.2s; margin-bottom: 4px; }
    .mobile-nav-link:hover, .mobile-nav-link.active { background: rgba(255,255,255,0.1); color: white; }
    .mobile-nav-link i { font-size: 14px; width: 18px; text-align: center; }
    .mobile-user-info { padding: 14px; border-top: 1px solid rgba(255,255,255,0.1); margin-top: 8px; }
    .mobile-user-name { font-size: 14px; font-weight: 700; color: white; }
    .mobile-user-email { font-size: 12px; color: rgba(255,255,255,0.5); margin-top: 2px; }
    .mobile-lang { display: flex; gap: 8px; padding: 10px 14px; }
    .mobile-lang a { padding: 6px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none; transition: all 0.2s; color: rgba(255,255,255,0.65); background: rgba(255,255,255,0.08); }
    .mobile-lang a.active { background: white; color: #1e40af; }

    @media (max-width: 640px) {
        .nav-links, .nav-right { display: none !important; }
        .nav-hamburger { display: flex !important; }
    }
</style>

@php $locale = app()->getLocale(); $isAr = $locale === 'ar'; @endphp

<nav class="main-nav" x-data="{ open: false }" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
    <div style="max-width:1280px; margin:0 auto; padding:0 24px; display:flex; align-items:center; justify-content:space-between; height:64px;">

        {{-- Logo --}}
        <a href="{{ route('dashboard') }}" class="nav-logo-wrapper">
            <div class="nav-logo-icon">🏢</div>
            <div>
                <div class="nav-logo-text">OfficeProc</div>
                <div class="nav-logo-sub">
                    {{ $isAr ? 'منصة توريد اللوازم المكتبية' : 'Office Supplies Platform' }}
                </div>
            </div>
        </a>

        {{-- Nav Links Desktop --}}
        <div class="nav-links">
            <a href="{{ route('dashboard') }}" class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i>
                {{ __('messages.dashboard') }}
            </a>
            <a href="{{ route('shop.index') }}" class="nav-link-item {{ request()->routeIs('shop.index') ? 'active' : '' }}">
                <i class="fa-solid fa-store"></i>
                {{ __('messages.shop') }}
            </a>
            <a href="{{ route('orders.my') }}" class="nav-link-item {{ request()->routeIs('orders.my') ? 'active' : '' }}">
                <i class="fa-solid fa-box"></i>
                {{ __('messages.my_orders') }}
            </a>

            @role('supplier')
                <a href="{{ route('products.index') }}" class="nav-link-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    {{ __('messages.my_products') }}
                </a>
                <a href="{{ route('supplier.dashboard') }}" class="nav-link-item {{ request()->routeIs('supplier.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line"></i>
                    {{ $isAr ? 'مبيعاتي' : 'My Sales' }}
                </a>
            @endrole

            @role('admin')
                <a href="{{ route('admin.dashboard') }}" class="nav-link-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    {{ __('messages.admin_panel') }}
                </a>
            @endrole
        </div>

        {{-- Right Side --}}
        <div class="nav-right">

            {{-- Gender Theme Switch --}}
            @auth
            <form method="POST" action="{{ route('gender.update') }}" style="display:inline; margin:0;">
                @csrf
                @if(auth()->user()->gender === 'female')
                    <input type="hidden" name="gender" value="male">
                    <button type="submit" class="gender-btn" title="{{ $isAr ? 'تغيير للثيم الأزرق' : 'Switch to Male Theme' }}">
                        <i class="fa-solid fa-mars"></i>
                    </button>
                @else
                    <input type="hidden" name="gender" value="female">
                    <button type="submit" class="gender-btn" title="{{ $isAr ? 'تغيير للثيم الوردي' : 'Switch to Female Theme' }}">
                        <i class="fa-solid fa-venus"></i>
                    </button>
                @endif
            </form>
            @endauth

            {{-- Language Switch --}}
            <div class="lang-switch">
                <a href="{{ route('language.switch', 'ar') }}" class="lang-btn {{ $isAr ? 'active' : '' }}">ع</a>
                <a href="{{ route('language.switch', 'en') }}" class="lang-btn {{ !$isAr ? 'active' : '' }}">EN</a>
            </div>

            {{-- User Dropdown --}}
            <div x-data="{ dropOpen: false }" style="position:relative;">
                <button @click="dropOpen = !dropOpen" class="nav-user-btn">
                    <i class="fa-solid fa-circle-user"></i>
                    {{ Auth::user()->name }}
                    <i class="fa-solid fa-chevron-down" style="font-size:10px; opacity:0.6;"></i>
                </button>

                <div x-show="dropOpen" @click.away="dropOpen = false" x-transition
                     class="nav-dropdown-content"
                     style="position:absolute; top:calc(100% + 8px); {{ $isAr ? 'left:0;' : 'right:0;' }} z-index:999;"
                     dir="{{ $isAr ? 'rtl' : 'ltr' }}">

                    <a href="{{ route('profile.edit') }}">
                        <i class="fa-solid fa-user"></i> {{ __('messages.profile') }}
                    </a>
                    <a href="{{ route('shop.index') }}">
                        <i class="fa-solid fa-store"></i> {{ __('messages.shop') }}
                    </a>
                    <a href="{{ route('orders.my') }}">
                        <i class="fa-solid fa-box"></i> {{ __('messages.my_orders') }}
                    </a>

                    @role('supplier')
                        <a href="{{ route('supplier.dashboard') }}">
                            <i class="fa-solid fa-chart-line"></i>
                            {{ $isAr ? 'مبيعاتي' : 'My Sales' }}
                        </a>
                    @endrole

                    <div class="nav-dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" style="color:#ef4444;">
                            <i class="fa-solid fa-right-from-bracket" style="color:#ef4444;"></i>
                            {{ __('messages.logout') }}
                        </button>
                    </form>
                </div>
            </div>

            {{-- Hamburger --}}
            <button @click="open = !open" class="nav-hamburger">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="open" x-transition class="mobile-menu" dir="{{ $isAr ? 'rtl' : 'ltr' }}">

        {{-- Mobile Lang + Gender Switch --}}
        <div style="display:flex; align-items:center; gap:10px; padding:10px 14px;">
            <div style="display:flex; gap:8px;">
                <a href="{{ route('language.switch', 'ar') }}"
                   style="padding:6px 16px; border-radius:8px; font-size:13px; font-weight:700; text-decoration:none; transition:all 0.2s; color:rgba(255,255,255,0.65); background:{{ $isAr ? 'white' : 'rgba(255,255,255,0.08)' }}; {{ $isAr ? 'color:#1e40af;' : '' }}">
                   العربية
                </a>
                <a href="{{ route('language.switch', 'en') }}"
                   style="padding:6px 16px; border-radius:8px; font-size:13px; font-weight:700; text-decoration:none; transition:all 0.2s; color:rgba(255,255,255,0.65); background:{{ !$isAr ? 'white' : 'rgba(255,255,255,0.08)' }}; {{ !$isAr ? 'color:#1e40af;' : '' }}">
                   English
                </a>
            </div>
            @auth
            <form method="POST" action="{{ route('gender.update') }}" style="margin:0;">
                @csrf
                @if(auth()->user()->gender === 'female')
                    <input type="hidden" name="gender" value="male">
                    <button type="submit" class="gender-btn">
                        <i class="fa-solid fa-mars"></i>
                    </button>
                @else
                    <input type="hidden" name="gender" value="female">
                    <button type="submit" class="gender-btn">
                        <i class="fa-solid fa-venus"></i>
                    </button>
                @endif
            </form>
            @endauth
        </div>

        <a href="{{ route('dashboard') }}" class="mobile-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i> {{ __('messages.dashboard') }}
        </a>
        <a href="{{ route('shop.index') }}" class="mobile-nav-link {{ request()->routeIs('shop.index') ? 'active' : '' }}">
            <i class="fa-solid fa-store"></i> {{ __('messages.shop') }}
        </a>
        <a href="{{ route('orders.my') }}" class="mobile-nav-link {{ request()->routeIs('orders.my') ? 'active' : '' }}">
            <i class="fa-solid fa-box"></i> {{ __('messages.my_orders') }}
        </a>

        @role('supplier')
            <a href="{{ route('products.index') }}" class="mobile-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="fa-solid fa-boxes-stacked"></i> {{ __('messages.my_products') }}
            </a>
            <a href="{{ route('supplier.dashboard') }}" class="mobile-nav-link {{ request()->routeIs('supplier.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> {{ $isAr ? 'مبيعاتي' : 'My Sales' }}
            </a>
        @endrole

        @role('admin')
            <a href="{{ route('admin.dashboard') }}" class="mobile-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-screwdriver-wrench"></i> {{ __('messages.admin_panel') }}
            </a>
        @endrole

        <div class="mobile-user-info">
            <div class="mobile-user-name">{{ Auth::user()->name }}</div>
            <div class="mobile-user-email">{{ Auth::user()->email }}</div>
        </div>

        <a href="{{ route('profile.edit') }}" class="mobile-nav-link">
            <i class="fa-solid fa-user"></i> {{ __('messages.profile') }}
        </a>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="mobile-nav-link" style="width:100%; border:none; cursor:pointer; color:#f87171; background:none;">
                <i class="fa-solid fa-right-from-bracket"></i> {{ __('messages.logout') }}
            </button>
        </form>
    </div>
</nav>
