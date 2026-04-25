<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('messages.footer_text') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f8fafc; color: #111827; direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}; }
        .navbar { background: white; padding: 16px 48px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 12px rgba(0,0,0,0.07); position: sticky; top: 0; z-index: 100; }
        .navbar-logo { display: flex; align-items: center; gap: 10px; }
        .navbar-logo-icon { width: 40px; height: 40px; background: linear-gradient(135deg, #1e40af, #3b82f6); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; color: white; }
        .navbar-logo-text { font-size: 18px; font-weight: 900; color: #1e40af; line-height: 1.1; }
        .navbar-logo-sub { font-size: 11px; color: #6b7280; font-weight: 400; }
        .navbar-links { display: flex; align-items: center; gap: 12px; }
        .nav-btn { padding: 9px 22px; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; transition: all 0.2s; cursor: pointer; border: none; }
        .nav-btn-outline { background: white; color: #1e40af; border: 1.5px solid #1e40af; }
        .nav-btn-outline:hover { background: #eff6ff; }
        .nav-btn-primary { background: linear-gradient(135deg, #1e40af, #3b82f6); color: white; box-shadow: 0 3px 10px rgba(30,64,175,0.3); }
        .nav-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(30,64,175,0.4); }
        .lang-switch { display: flex; gap: 4px; background: #f3f4f6; border-radius: 8px; padding: 3px; }
        .lang-btn { padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none; transition: all 0.2s; color: #6b7280; }
        .lang-btn.active { background: white; color: #1e40af; box-shadow: 0 1px 4px rgba(0,0,0,0.1); }
        .hero { background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1d4ed8 100%); color: white; padding: 90px 48px; display: flex; align-items: center; justify-content: space-between; gap: 48px; flex-wrap: wrap; position: relative; overflow: hidden; }
        .hero::before { content: ''; position: absolute; inset: 0; background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Crect x='0' y='0' width='40' height='40'/%3E%3Crect x='40' y='40' width='40' height='40'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); }
        .hero-content { position: relative; z-index: 1; max-width: 580px; }
        .hero-badge { display: inline-flex; align-items: center; gap: 6px; background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.4); padding: 6px 16px; border-radius: 50px; font-size: 12px; font-weight: 600; margin-bottom: 24px; color: #93c5fd; }
        .hero h1 { font-size: 46px; font-weight: 900; line-height: 1.15; margin-bottom: 16px; }
        .hero h1 span { color: #60a5fa; }
        .hero p { font-size: 16px; opacity: 0.85; line-height: 1.7; margin-bottom: 36px; }
        .hero-btns { display: flex; gap: 12px; flex-wrap: wrap; }
        .hero-btn-primary { padding: 14px 32px; background: white; color: #1e40af; border-radius: 10px; font-size: 15px; font-weight: 700; text-decoration: none; transition: all 0.2s; box-shadow: 0 4px 14px rgba(0,0,0,0.2); }
        .hero-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.25); }
        .hero-btn-ghost { padding: 14px 32px; background: rgba(255,255,255,0.1); color: white; border: 1.5px solid rgba(255,255,255,0.3); border-radius: 10px; font-size: 15px; font-weight: 700; text-decoration: none; transition: all 0.2s; }
        .hero-btn-ghost:hover { background: rgba(255,255,255,0.2); }
        .hero-cards { position: relative; z-index: 1; display: flex; flex-direction: column; gap: 14px; }
        .hero-card { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 14px; padding: 16px 20px; display: flex; align-items: center; gap: 14px; backdrop-filter: blur(10px); min-width: 260px; }
        .hero-card-icon { font-size: 28px; color: white; width: 40px; text-align: center; }
        .hero-card-title { font-size: 14px; font-weight: 700; color: white; }
        .hero-card-desc { font-size: 12px; color: rgba(255,255,255,0.6); margin-top: 2px; }
        .stats-section { background: white; padding: 48px 20px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); }
        .stats-grid { max-width: 1000px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 24px; text-align: center; }
        .stat-item { padding: 16px; }
        .stat-item h3 { font-size: 36px; font-weight: 900; color: #1e40af; }
        .stat-item p { font-size: 14px; color: #6b7280; margin-top: 6px; font-weight: 500; }
        .roles-section { padding: 80px 20px; max-width: 1100px; margin: 0 auto; }
        .section-title { text-align: center; margin-bottom: 48px; }
        .section-title h2 { font-size: 32px; font-weight: 800; color: #111827; margin-bottom: 10px; }
        .section-title p { font-size: 15px; color: #6b7280; }
        .roles-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 24px; }
        .role-card { background: white; border-radius: 20px; padding: 32px; box-shadow: 0 2px 16px rgba(0,0,0,0.07); transition: all 0.3s ease; border-top: 4px solid transparent; }
        .role-card:hover { transform: translateY(-6px); box-shadow: 0 16px 40px rgba(0,0,0,0.12); }
        .role-card.blue { border-top-color: #3b82f6; }
        .role-card.green { border-top-color: #10b981; }
        .role-card.purple { border-top-color: #8b5cf6; }
        .role-icon { font-size: 36px; margin-bottom: 16px; }
        .role-card.blue .role-icon { color: #3b82f6; }
        .role-card.green .role-icon { color: #10b981; }
        .role-card.purple .role-icon { color: #8b5cf6; }
        .role-title { font-size: 20px; font-weight: 800; color: #111827; margin-bottom: 8px; }
        .role-desc { font-size: 14px; color: #6b7280; line-height: 1.6; margin-bottom: 16px; }
        .role-features { list-style: none; display: flex; flex-direction: column; gap: 8px; }
        .role-features li { font-size: 13px; color: #374151; display: flex; align-items: center; gap: 8px; }
        .role-features li::before { content: '✓'; color: #10b981; font-weight: 700; }
        .features-section { background: #f8fafc; padding: 80px 20px; }
        .features-inner { max-width: 1100px; margin: 0 auto; }
        .features-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; }
        .feature-card { background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); transition: all 0.3s ease; text-align: center; }
        .feature-card:hover { transform: translateY(-4px); box-shadow: 0 10px 28px rgba(0,0,0,0.1); }
        .feature-icon { width: 56px; height: 56px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 22px; margin: 0 auto 14px; }
        .feature-card h3 { font-size: 16px; font-weight: 700; color: #111827; margin-bottom: 8px; }
        .feature-card p { font-size: 13px; color: #6b7280; line-height: 1.6; }
        .cta-section { background: linear-gradient(135deg, #0f172a, #1e3a8a); color: white; text-align: center; padding: 80px 20px; }
        .cta-section h2 { font-size: 36px; font-weight: 900; margin-bottom: 14px; }
        .cta-section p { font-size: 16px; opacity: 0.8; margin-bottom: 36px; max-width: 500px; margin-left: auto; margin-right: auto; }
        .cta-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
        .cta-btn-white { padding: 14px 36px; background: white; color: #1e40af; border-radius: 10px; font-size: 15px; font-weight: 700; text-decoration: none; transition: all 0.2s; box-shadow: 0 4px 14px rgba(0,0,0,0.2); }
        .cta-btn-white:hover { transform: translateY(-2px); }
        .cta-btn-ghost { padding: 14px 36px; background: rgba(255,255,255,0.1); color: white; border: 1.5px solid rgba(255,255,255,0.3); border-radius: 10px; font-size: 15px; font-weight: 700; text-decoration: none; transition: all 0.2s; }
        .cta-btn-ghost:hover { background: rgba(255,255,255,0.2); }
        .footer { background: #0f172a; color: #64748b; text-align: center; padding: 28px; font-size: 13px; }
        .footer span { color: #3b82f6; font-weight: 600; }
        @media (max-width: 768px) { .hero { padding: 60px 24px; } .hero h1 { font-size: 30px; } .navbar { padding: 14px 20px; } .hero-cards { display: none; } }

        /* Loading Screen */
        #page-loader {
            position: fixed;
            inset: 0;
            background: #0f172a;
            z-index: 99999;
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
            overflow: hidden;
        }
        #page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }
        .loader-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.2;
            animation: loader-float 6s ease-in-out infinite;
        }
        .loader-orb.orb1 { width: 350px; height: 350px; background: #3b82f6; top: -100px; left: -80px; }
        .loader-orb.orb2 { width: 250px; height: 250px; background: #818cf8; bottom: -80px; right: -60px; animation-delay: -3s; }
        @keyframes loader-float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-20px)} }
        .loader-icon {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            border-radius: 22px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 28px;
            box-shadow: 0 0 50px rgba(59,130,246,0.35);
            animation: loader-pulse 2s ease-in-out infinite;
            font-size: 32px;
            color: white;
        }
        @keyframes loader-pulse { 0%,100%{transform:scale(1)} 50%{transform:scale(1.07)} }
        .loader-title { color: white; font-size: 22px; font-weight: 700; margin-bottom: 6px; font-family: 'Segoe UI', sans-serif; }
        .loader-sub   { color: rgba(255,255,255,0.4); font-size: 13px; margin-bottom: 36px; font-family: 'Segoe UI', sans-serif; }
        .loader-progress-track {
            width: 200px; height: 3px;
            background: rgba(255,255,255,0.1);
            border-radius: 99px; overflow: hidden;
        }
        .loader-progress-bar {
            height: 100%; width: 0%;
            background: linear-gradient(90deg, #3b82f6, #818cf8);
            border-radius: 99px;
            animation: loader-bar 2s ease-in-out forwards;
        }
        @keyframes loader-bar { 0%{width:0%} 90%{width:100%} 100%{width:100%} }
        .loader-dots { display: flex; gap: 8px; margin-top: 22px; }
        .loader-dots span {
            width: 7px; height: 7px; border-radius: 50%;
            background: rgba(255,255,255,0.3);
            animation: loader-blink 1.4s ease-in-out infinite;
        }
        .loader-dots span:nth-child(2){animation-delay:.2s}
        .loader-dots span:nth-child(3){animation-delay:.4s}
        @keyframes loader-blink { 0%,80%,100%{opacity:0.3} 40%{opacity:1} }

.rocket-wrapper {
    display: inline-block;
    position: relative;
    margin-left: 10px;
    margin-right: 10px;
    animation: rocket-fly 1.5s ease-in-out infinite;
}
.rocket-icon {
    font-size: 36px;
    background: linear-gradient(135deg, #f97316, #ef4444);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline-block;
    transform: rotate(45deg);
}
.rocket-fire {
    position: absolute;
    top: 50%;
    left: -14px;
    transform: translateY(-50%) rotate(90deg);
    width: 10px;
    height: 18px;
    background: linear-gradient(to bottom, #facc15, #f97316, #ef4444);
    border-radius: 50% 50% 80% 80%;
    animation: fire-flicker 0.15s ease-in-out infinite alternate;
    filter: blur(1px);
}
@keyframes rocket-fly {
    0%   { transform: translate(0, 0); }
    50%  { transform: translate(4px, -4px); }
    100% { transform: translate(0, 0); }
}
@keyframes fire-flicker {
    0%   { height: 16px; opacity: 0.9; }
    100% { height: 22px; opacity: 1; }
}
    </style>
</head>
<body>

    {{-- Loading Screen --}}
    <div id="page-loader">
        <div class="loader-orb orb1"></div>
        <div class="loader-orb orb2"></div>
        <div class="loader-icon">
            <i class="fa-solid fa-building"></i>
        </div>
        <div class="loader-title">OfficeProc</div>
        <div class="loader-sub">{{ __('messages.loading') ?? 'جارٍ التحميل...' }}</div>
        <div class="loader-progress-track">
            <div class="loader-progress-bar"></div>
        </div>
        <div class="loader-dots">
            <span></span><span></span><span></span>
        </div>
    </div>

    {{-- Navbar --}}
    <nav class="navbar">
        <div class="navbar-logo">
            <div class="navbar-logo-icon">
                <i  class="fa-solid fa-building"></i>
            </div>
            <div>
                <div class="navbar-logo-text">OfficeProc</div>
                <div class="navbar-logo-sub">{{ __('messages.nav_logo_sub') }}</div>
            </div>
        </div>
        <div class="navbar-links">
            {{-- Language Switch --}}
            <div class="lang-switch">
                <a href="{{ route('language.switch', 'ar') }}" class="lang-btn {{ app()->getLocale() === 'ar' ? 'active' : '' }}">ع</a>
                <a href="{{ route('language.switch', 'en') }}" class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
            </div>
            @auth
                <a href="{{ route('shop.index') }}" class="nav-btn nav-btn-outline">
                    <i style="margin-inline-end: 6px;" class="fa-solid fa-store me-1"></i> {{ __('messages.browse_products') }}
                </a>
                <a href="{{ route('dashboard') }}" class="nav-btn nav-btn-primary">
                    <i style="margin-inline-end: 6px;" class="fa-solid fa-gauge-high me-1"></i> {{ __('messages.control_panel') }}
                </a>
            @else
                <a href="{{ route('login') }}" class="nav-btn nav-btn-outline">
                    <i style="margin-inline-end: 6px;" class="fa-solid fa-right-to-bracket me-1"></i> {{ __('messages.login') }}
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="nav-btn nav-btn-primary">
                        <i style="margin-inline-end: 6px;" class="fa-solid fa-user-plus me-1"></i> {{ __('messages.register') }}
                    </a>
                @endif
            @endauth
        </div>
    </nav>

    {{-- Hero --}}
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fa-solid fa-flask"></i> {{ __('messages.graduation_project') }}
            </div>
            <h1>{!! __('messages.hero_title') !!}</h1>
            <p>{{ __('messages.hero_desc') }}</p>
            <div class="hero-btns">
                <a href="{{ route('shop.index') }}" class="hero-btn-primary">
                    <i style="margin-inline-end: 6px;" class="fa-solid fa-cart-shopping me-2"></i>{{ __('messages.start_shopping') }}
                </a>
                @guest
                    <a href="{{ route('register') }}" class="hero-btn-ghost">
                        <i style="margin-inline-end: 6px;" class="fa-solid fa-user-plus me-2"></i>{{ __('messages.create_free_account') }}
                    </a>
                @endguest
            </div>
        </div>
        <div class="hero-cards">
            <div class="hero-card">
                <div class="hero-card-icon">
                    <i class="fa-solid fa-building"></i>
                </div>
                <div>
                    <div class="hero-card-title">{{ __('messages.for_organizations') }}</div>
                    <div class="hero-card-desc">{{ __('messages.for_organizations_desc') }}</div>
                </div>
            </div>
            <div class="hero-card">
                <div class="hero-card-icon">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <div class="hero-card-title">{{ __('messages.for_suppliers') }}</div>
                    <div class="hero-card-desc">{{ __('messages.for_suppliers_desc') }}</div>
                </div>
            </div>
            <div class="hero-card">
                <div class="hero-card-icon">
                    <i class="fa-solid fa-gear"></i>
                </div>
                <div>
                    <div class="hero-card-title">{{ __('messages.for_admins') }}</div>
                    <div class="hero-card-desc">{{ __('messages.for_admins_desc') }}</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <div class="stats-section">
        <div class="stats-grid">
            <div class="stat-item"><h3>3</h3><p>{{ __('messages.user_roles_count') }}</p></div>
            <div class="stat-item"><h3>26</h3><p>{{ __('messages.use_cases') }}</p></div>
            <div class="stat-item"><h3>100%</h3><p>{{ __('messages.web_based') }}</p></div>
            <div class="stat-item"><h3>Laravel</h3><p>{{ __('messages.backend_tech') }}</p></div>
        </div>
    </div>

    {{-- Roles --}}
    <section class="roles-section">
        <div class="section-title">
            <h2>{{ __('messages.platform_roles_title') }}</h2>
            <p>{{ __('messages.platform_roles_desc') }}</p>
        </div>
        <div class="roles-grid">
            <div class="role-card blue">
                <div class="role-icon"><i class="fa-solid fa-building"></i></div>
                <div class="role-title">{{ __('messages.org_title') }}</div>
                <div class="role-desc">{{ __('messages.org_desc') }}</div>
                <ul class="role-features">
                    <li>{{ __('messages.org_f1') }}</li>
                    <li>{{ __('messages.org_f2') }}</li>
                    <li>{{ __('messages.org_f3') }}</li>
                    <li>{{ __('messages.org_f4') }}</li>
                    <li>{{ __('messages.org_f5') }}</li>
                    <li>{{ __('messages.org_f6') }}</li>
                </ul>
            </div>
            <div class="role-card green">
                <div class="role-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
                <div class="role-title">{{ __('messages.sup_title') }}</div>
                <div class="role-desc">{{ __('messages.sup_desc') }}</div>
                <ul class="role-features">
                    <li>{{ __('messages.sup_f1') }}</li>
                    <li>{{ __('messages.sup_f2') }}</li>
                    <li>{{ __('messages.sup_f3') }}</li>
                    <li>{{ __('messages.sup_f4') }}</li>
                    <li>{{ __('messages.sup_f5') }}</li>
                </ul>
            </div>
            <div class="role-card purple">
                <div class="role-icon"><i class="fa-solid fa-gear"></i></div>
                <div class="role-title">{{ __('messages.adm_title') }}</div>
                <div class="role-desc">{{ __('messages.adm_desc') }}</div>
                <ul class="role-features">
                    <li>{{ __('messages.adm_f1') }}</li>
                    <li>{{ __('messages.adm_f2') }}</li>
                    <li>{{ __('messages.adm_f3') }}</li>
                    <li>{{ __('messages.adm_f4') }}</li>
                    <li>{{ __('messages.adm_f5') }}</li>
                    <li>{{ __('messages.adm_f6') }}</li>
                </ul>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="features-section">
        <div class="features-inner">
            <div class="section-title">
                <h2>{{ __('messages.platform_features_title') }}</h2>
                <p>{{ __('messages.platform_features_desc') }}</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#dbeafe;">
                        <i class="fa-solid fa-lock" style="color:#1d4ed8;"></i>
                    </div>
                    <h3>{{ __('messages.feat1_title') }}</h3>
                    <p>{{ __('messages.feat1_desc') }}</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background:#d1fae5;">
                        <i class="fa-solid fa-credit-card" style="color:#059669;"></i>
                    </div>
                    <h3>{{ __('messages.feat2_title') }}</h3>
                    <p>{{ __('messages.feat2_desc') }}</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background:#fef3c7;">
                        <i class="fa-solid fa-file-lines" style="color:#d97706;"></i>
                    </div>
                    <h3>{{ __('messages.feat3_title') }}</h3>
                    <p>{{ __('messages.feat3_desc') }}</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background:#ede9fe;">
                        <i class="fa-solid fa-arrows-rotate" style="color:#7c3aed;"></i>
                    </div>
                    <h3>{{ __('messages.feat4_title') }}</h3>
                    <p>{{ __('messages.feat4_desc') }}</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background:#fee2e2;">
                        <i class="fa-solid fa-chart-bar" style="color:#dc2626;"></i>
                    </div>
                    <h3>{{ __('messages.feat5_title') }}</h3>
                    <p>{{ __('messages.feat5_desc') }}</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background:#dcfce7;">
                        <i class="fa-solid fa-truck" style="color:#16a34a;"></i>
                    </div>
                    <h3>{{ __('messages.feat6_title') }}</h3>
                    <p>{{ __('messages.feat6_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="cta-section">
        <h2>{{ __('messages.cta_title') }}
            <span class="rocket-wrapper">
        <i class="fa-solid fa-rocket rocket-icon"></i>
        <span class="rocket-fire"></span>
    </span>
    </h2>
        <p>{{ __('messages.cta_desc') }}</p>
        <div class="cta-btns">
            <a href="{{ route('shop.index') }}" class="cta-btn-white">    <i style="margin-inline-end: 6px;"class="fa-solid fa-store me-2"></i>{{ __('messages.browse_products') }}
            </a>
            @guest
                <a href="{{ route('register') }}" class="cta-btn-ghost">
                        <i class="fa-solid fa-user-plus me-2" style="margin-inline-end: 6px;"></i>{{ __('messages.create_free_account') }}
                </a>
            @endguest
        </div>
    </section>

    {{-- Footer --}}
    <footer class="footer">
        <p>© {{ date('Y') }} <span>{{ __('messages.footer_text') }}</span> — {{ __('messages.footer_sub') }}</p>
    </footer>

    <script>
        var loaderTimer = setTimeout(function () {
            var loader = document.getElementById('page-loader');
            loader.style.display = 'flex';
        }, 200);

        window.addEventListener('load', function () {
            clearTimeout(loaderTimer);
            var loader = document.getElementById('page-loader');
            loader.classList.add('hidden');
        });
    </script>

</body>
</html>
