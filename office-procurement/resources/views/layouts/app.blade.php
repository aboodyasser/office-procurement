<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    </head>
    <script>
    setTimeout(function () {
        document.querySelectorAll('.alert-success, .alert-error, .alert-warning, .alert-info').forEach(function(el) {
            el.style.transition = 'opacity 0.5s ease';
            el.style.opacity = '0';
            setTimeout(function() { el.remove(); }, 500);
        });
    }, 5000);
</script>
    <body class="font-sans antialiased {{ auth()->check() && auth()->user()->gender === 'female' ? 'female-theme' : 'male-theme' }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Loading Screen -->
<div id="page-loader">
    <div class="loader-orb orb1"></div>
    <div class="loader-orb orb2"></div>

    <div class="loader-icon">
        <i class="fa-solid fa-store"></i>
    </div>

    <div class="loader-title">متجرنا الإلكتروني</div>
    <div class="loader-sub">جارٍ تحميل المنتجات...</div>

    <div class="loader-progress-track">
        <div class="loader-progress-bar"></div>
    </div>

    <div class="loader-dots">
        <span></span><span></span><span></span>
    </div>
</div>

<style>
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

.loader-title { color: white; font-size: 22px; font-weight: 700; margin-bottom: 6px; }
.loader-sub   { color: rgba(255,255,255,0.4); font-size: 13px; margin-bottom: 36px; }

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
</style>

<script>
    var loaderTimer = setTimeout(function () {
        document.getElementById('page-loader').style.display = 'flex';
    }, 200); // لو الصفحة ما حملت خلال 200ms، اظهر اللودر

    window.addEventListener('load', function () {
        clearTimeout(loaderTimer); // لو حملت بسرعة، لا تظهره أصلاً
        document.getElementById('page-loader').classList.add('hidden');
    });
</script>
    </body>
</html>
