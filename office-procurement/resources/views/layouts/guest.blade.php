<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            * { box-sizing: border-box; }
            body {
                margin: 0;
                min-height: 100vh;
                background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1d4ed8 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: 'Figtree', 'Segoe UI', sans-serif;
                direction: rtl;
            }
            .auth-wrapper {
                width: 100%;
                max-width: 460px;
                padding: 16px;
            }
            .auth-logo {
                text-align: center;
                margin-bottom: 28px;
            }
            .auth-logo-icon {
                width: 60px;
                height: 60px;
                background: white;
                border-radius: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 28px;
                margin: 0 auto 12px;
                box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            }
            .auth-logo-title {
                font-size: 22px;
                font-weight: 900;
                color: white;
            }
            .auth-logo-sub {
                font-size: 13px;
                color: rgba(255,255,255,0.6);
                margin-top: 4px;
            }
            .auth-card {
                background: white;
                border-radius: 20px;
                padding: 36px 32px;
                box-shadow: 0 24px 64px rgba(0,0,0,0.3);
            }
            .auth-card-title {
                font-size: 22px;
                font-weight: 800;
                color: #111827;
                margin-bottom: 6px;
                text-align: center;
            }
            .auth-card-sub {
                font-size: 13px;
                color: #6b7280;
                text-align: center;
                margin-bottom: 28px;
            }

            /* Override Tailwind inputs */
            .auth-card input[type="text"],
            .auth-card input[type="email"],
            .auth-card input[type="password"] {
                width: 100%;
                padding: 11px 14px;
                border: 1.5px solid #e5e7eb;
                border-radius: 10px;
                font-size: 14px;
                outline: none;
                transition: border-color 0.2s, box-shadow 0.2s;
                background: #f9fafb;
                color: #111827;
                direction: rtl;
                text-align: right;
            }
            .auth-card input[type="text"]:focus,
            .auth-card input[type="email"]:focus,
            .auth-card input[type="password"]:focus {
                border-color: #1d4ed8;
                background: white;
                box-shadow: 0 0 0 3px rgba(29,78,216,0.1);
            }
            .auth-card label {
                display: block;
                font-size: 13px;
                font-weight: 600;
                color: #374151;
                margin-bottom: 6px;
            }
            .auth-card .mt-4 { margin-top: 16px; }
            .auth-card .mt-6 { margin-top: 24px; }

            /* Primary Button */
            .auth-card button[type="submit"],
            .auth-card .primary-btn {
                width: 100%;
                padding: 12px;
                background: linear-gradient(135deg, #1e40af, #3b82f6);
                color: white;
                border: none;
                border-radius: 10px;
                font-size: 15px;
                font-weight: 700;
                cursor: pointer;
                transition: all 0.2s;
                box-shadow: 0 4px 14px rgba(29,78,216,0.35);
                margin-top: 8px;
            }
            .auth-card button[type="submit"]:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(29,78,216,0.45);
            }

            /* Links */
            .auth-card a {
                color: #1d4ed8;
                font-size: 13px;
                font-weight: 600;
                text-decoration: none;
                transition: color 0.2s;
            }
            .auth-card a:hover { color: #1e40af; text-decoration: underline; }

            /* Remember me */
            .auth-card .remember-row {
                display: flex;
                align-items: center;
                gap: 8px;
                margin-top: 14px;
            }
            .auth-card .remember-row input[type="checkbox"] {
                width: 16px;
                height: 16px;
                accent-color: #1d4ed8;
                direction: ltr;
            }
            .auth-card .remember-row span {
                font-size: 13px;
                color: #6b7280;
            }

            /* Action Row */
            .auth-action-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-top: 20px;
                gap: 12px;
                flex-wrap: wrap;
            }

            /* Footer link */
            .auth-footer {
                text-align: center;
                margin-top: 20px;
            }
            .auth-footer a {
                color: rgba(255,255,255,0.7);
                font-size: 13px;
                text-decoration: none;
                transition: color 0.2s;
            }
            .auth-footer a:hover { color: white; }

            /* Error messages */
            .auth-card .text-red-600 { color: #dc2626; font-size: 12px; margin-top: 4px; }

            /* Divider */
            .auth-divider {
                text-align: center;
                margin: 20px 0;
                position: relative;
            }
            .auth-divider::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 0;
                right: 0;
                height: 1px;
                background: #e5e7eb;
            }
            .auth-divider span {
                background: white;
                padding: 0 12px;
                font-size: 12px;
                color: #9ca3af;
                position: relative;
            }
        </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
    <body>
        <div class="auth-wrapper">
            {{-- Logo --}}
            <div class="auth-logo">
                <a href="/" style="text-decoration:none;">
                    <div class="auth-logo-icon">🏢</div>
                    <div class="auth-logo-title">OfficeProc</div>
                    <div class="auth-logo-sub">{{ __('messages.welcome_subtitle') }}</div>
                </a>
            </div>

            {{-- Card --}}
            <div class="auth-card">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            <div class="auth-footer">
                <a href="{{ url('/') }}">{{ __('messages.back_to_home') }}</a>
            </div>
        </div>
    </body>
</html>
