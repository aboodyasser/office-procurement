<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
            <i class="fa-solid fa-gauge-high me-2" style="color: var(--color-primary);"></i> {{ __('messages.dashboard') }}
        </h2>
    </x-slot>

    <style>
        * { box-sizing: border-box; }
        .dash-wrapper { max-width: 1280px; margin: 0 auto; padding: 32px 16px; direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}; }
        .alert-error { background: #fee2e2; color: #b91c1c; padding: 12px 20px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 10px; border: 1px solid #fecaca; }

        .welcome-banner { background: var(--color-nav-gradient); border-radius: 20px; padding: 32px 36px; margin-bottom: 28px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; position: relative; overflow: hidden; }
        .welcome-banner::before { content: ''; position: absolute; inset: 0; background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/svg%3E"); }
        .welcome-content { position: relative; z-index: 1; }
        .welcome-greeting { font-size: 13px; color: rgba(255,255,255,0.6); margin-bottom: 6px; display: flex; align-items: center; gap: 6px; }
        .welcome-name { font-size: 26px; font-weight: 900; color: white; margin-bottom: 8px; }
        .welcome-sub { font-size: 14px; color: rgba(255,255,255,0.7); }
        .welcome-actions { position: relative; z-index: 1; display: flex; gap: 12px; flex-wrap: wrap; }
        .welcome-btn { display: inline-flex; align-items: center; gap: 8px; padding: 11px 24px; border-radius: 10px; font-size: 14px; font-weight: 700; text-decoration: none; transition: all 0.2s; }
        .welcome-btn-primary { background: white; color: var(--color-primary-dark); box-shadow: 0 4px 14px rgba(0,0,0,0.2); }
        .welcome-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.25); }
        .welcome-btn-ghost { background: rgba(255,255,255,0.12); color: white; border: 1.5px solid rgba(255,255,255,0.3); }
        .welcome-btn-ghost:hover { background: rgba(255,255,255,0.22); }

        .quick-actions { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .quick-card { background: white; border-radius: 16px; padding: 24px 20px; text-align: center; box-shadow: 0 2px 12px rgba(0,0,0,0.07); text-decoration: none; transition: all 0.3s ease; border-bottom: 3px solid transparent; }
        .quick-card:hover { transform: translateY(-5px); box-shadow: 0 12px 32px rgba(0,0,0,0.12); }
        .quick-card.primary-card { border-bottom-color: var(--color-primary); }
        .quick-card.green { border-bottom-color: #10b981; }
        .quick-card.purple { border-bottom-color: #8b5cf6; }
        .quick-card.orange { border-bottom-color: #f59e0b; }
        .quick-card-icon { width: 56px; height: 56px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 22px; margin: 0 auto 12px; }
        .quick-card h3 { font-size: 15px; font-weight: 700; color: #111827; margin-bottom: 4px; }
        .quick-card p { font-size: 12px; color: #6b7280; }

        .info-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-bottom: 28px; }
        .info-card { background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); }
        .info-card-title { font-size: 15px; font-weight: 800; color: #111827; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; padding-bottom: 12px; border-bottom: 2px solid #f3f4f6; }
        .info-card-title i { color: var(--color-primary); }
        .info-item { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid #f9fafb; }
        .info-item:last-child { border-bottom: none; }
        .info-item-icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0; }
        .info-item-text h4 { font-size: 13px; font-weight: 700; color: #111827; }
        .info-item-text p { font-size: 12px; color: #6b7280; margin-top: 2px; }
        .icon-primary { background: var(--color-primary-light); }
    </style>

    <div class="dash-wrapper">

        @if(session('error'))
            <div class="alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- Welcome Banner --}}
        <div class="welcome-banner">
            <div class="welcome-content">
                <div class="welcome-greeting">
                    <i class="fa-solid fa-sun"></i> {{ __('messages.greeting') }}
                </div>
                <div class="welcome-name">{{ Auth::user()->name }} 👋</div>
                <div class="welcome-sub">
                    <i class="fa-solid fa-envelope me-1"></i>
                    {{ Auth::user()->email }}
                </div>
            </div>
            <div class="welcome-actions">
                <a href="{{ route('shop.index') }}" class="welcome-btn welcome-btn-primary">
                    <i class="fa-solid fa-store"></i> {{ __('messages.browse_shop') }}
                </a>
                <a href="{{ route('orders.my') }}" class="welcome-btn welcome-btn-ghost">
                    <i class="fa-solid fa-box"></i> {{ __('messages.my_orders') }}
                </a>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="quick-actions">
            <a href="{{ route('shop.index') }}" class="quick-card primary-card">
                <div class="quick-card-icon icon-primary">
                    <i class="fa-solid fa-store" style="color: var(--color-primary);"></i>
                </div>
                <h3>{{ __('messages.browse_shop') }}</h3>
                <p>{{ __('messages.browse_all_products') }}</p>
            </a>
            <a href="{{ route('orders.my') }}" class="quick-card green">
                <div class="quick-card-icon" style="background:#d1fae5;">
                    <i class="fa-solid fa-box" style="color:#059669;"></i>
                </div>
                <h3>{{ __('messages.my_orders') }}</h3>
                <p>{{ __('messages.track_orders') }}</p>
            </a>
            <a href="{{ route('profile.edit') }}" class="quick-card purple">
                <div class="quick-card-icon" style="background:#ede9fe;">
                    <i class="fa-solid fa-user" style="color:#7c3aed;"></i>
                </div>
                <h3>{{ __('messages.profile') }}</h3>
                <p>{{ __('messages.edit_profile') }}</p>
            </a>
            <a href="{{ route('shop.index') }}?category=" class="quick-card orange">
                <div class="quick-card-icon" style="background:#fef3c7;">
                    <i class="fa-solid fa-tags" style="color:#d97706;"></i>
                </div>
                <h3>{{ __('messages.categories') }}</h3>
                <p>{{ __('messages.browse_by_category') }}</p>
            </a>
        </div>

        {{-- Info Grid --}}
        <div class="info-grid">
            {{-- How to order --}}
            <div class="info-card">
                <div class="info-card-title">
                    <i class="fa-solid fa-circle-info"></i> {{ __('messages.how_to_order') }}
                </div>
                <div class="info-item">
                    <div class="info-item-icon icon-primary">
                        <i class="fa-solid fa-magnifying-glass" style="color: var(--color-primary);"></i>
                    </div>
                    <div class="info-item-text">
                        <h4>{{ __('messages.search_product') }}</h4>
                        <p>{{ __('messages.search_product_desc') }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item-icon" style="background:#d1fae5;">
                        <i class="fa-solid fa-cart-plus" style="color:#059669;"></i>
                    </div>
                    <div class="info-item-text">
                        <h4>{{ __('messages.add_to_cart') }}</h4>
                        <p>{{ __('messages.add_to_cart_desc') }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item-icon" style="background:#fef3c7;">
                        <i class="fa-solid fa-check" style="color:#d97706;"></i>
                    </div>
                    <div class="info-item-text">
                        <h4>{{ __('messages.complete_order') }}</h4>
                        <p>{{ __('messages.complete_order_desc') }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item-icon" style="background:#ede9fe;">
                        <i class="fa-solid fa-truck" style="color:#7c3aed;"></i>
                    </div>
                    <div class="info-item-text">
                        <h4>{{ __('messages.track_order') }}</h4>
                        <p>{{ __('messages.track_order_desc') }}</p>
                    </div>
                </div>
            </div>

            {{-- Account Info --}}
            <div class="info-card">
                <div class="info-card-title">
                    <i class="fa-solid fa-user"></i> {{ __('messages.account_info') }}
                </div>
                <div class="info-item">
                    <div class="info-item-icon icon-primary">
                        <i class="fa-solid fa-user" style="color: var(--color-primary);"></i>
                    </div>
                    <div class="info-item-text">
                        <h4>{{ __('messages.name') }}</h4>
                        <p>{{ Auth::user()->name }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item-icon" style="background:#d1fae5;">
                        <i class="fa-solid fa-envelope" style="color:#059669;"></i>
                    </div>
                    <div class="info-item-text">
                        <h4>{{ __('messages.email') }}</h4>
                        <p>{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item-icon" style="background:#fef3c7;">
                        <i class="fa-solid fa-shield" style="color:#d97706;"></i>
                    </div>
                    <div class="info-item-text">
                        <h4>{{ __('messages.role') }}</h4>
                        <p>
                            @if(Auth::user()->hasRole('admin'))
                                {{ __('messages.role_admin') }}
                            @elseif(Auth::user()->hasRole('supplier'))
                                {{ __('messages.role_supplier') }}
                            @else
                                {{ __('messages.role_user') }}
                            @endif
                        </p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item-icon" style="background:#ede9fe;">
                        <i class="fa-solid fa-calendar" style="color:#7c3aed;"></i>
                    </div>
                    <div class="info-item-text">
                        <h4>{{ __('messages.join_date') }}</h4>
                        <p>{{ Auth::user()->created_at->format('Y/m/d') }}</p>
                    </div>
                </div>
            </div>

            {{-- Platform Features --}}
            <div class="info-card">
                <div class="info-card-title">
                    <i class="fa-solid fa-star"></i> {{ __('messages.platform_features') }}
                </div>
                <div class="info-item">
                    <div class="info-item-icon icon-primary">
                        <i class="fa-solid fa-store" style="color: var(--color-primary);"></i>
                    </div>
                    <div class="info-item-text">
                        <h4>{{ __('messages.full_store') }}</h4>
                        <p>{{ __('messages.full_store_desc') }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item-icon" style="background:#d1fae5;">
                        <i class="fa-solid fa-truck-fast" style="color:#059669;"></i>
                    </div>
                    <div class="info-item-text">
                        <h4>{{ __('messages.fast_delivery') }}</h4>
                        <p>{{ __('messages.fast_delivery_desc') }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item-icon" style="background:#fef3c7;">
                        <i class="fa-solid fa-shield-halved" style="color:#d97706;"></i>
                    </div>
                    <div class="info-item-text">
                        <h4>{{ __('messages.secure_payment') }}</h4>
                        <p>{{ __('messages.secure_payment_desc') }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item-icon" style="background:#ede9fe;">
                        <i class="fa-solid fa-headset" style="color:#7c3aed;"></i>
                    </div>
                    <div class="info-item-text">
                        <h4>{{ __('messages.support') }}</h4>
                        <p>{{ __('messages.support_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
