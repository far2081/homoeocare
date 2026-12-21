@php
    $siteSettings = \App\Models\PlatformSetting::allSettings();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? ($siteSettings['platform_name'] . ' — ' . $siteSettings['tagline']) }}</title>
    <meta name="description" content="{{ $siteSettings['platform_name'] }} — Pakistan's Homeopathic Healthcare Network connecting patients with verified homeopathic doctors, clinics, and medical stores.">
    <meta name="theme-color" content="#16766D">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="HOMEOCARE">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
    @if(!empty($siteSettings['favicon_path']))
        <link rel="icon" href="{{ asset('storage/' . $siteSettings['favicon_path']) }}">
    @else
        <link rel="icon" type="image/png" href="/icons/icon-192x192.png">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col bg-[#F7F5EF] text-[#263632] overflow-x-hidden">

    {{-- Top Navigation --}}
    <header x-data="{ mobileOpen: false, loginOpen: false, registerOpen: false }" @keydown.escape.window="mobileOpen = false; loginOpen = false; registerOpen = false" class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-[#123F3B]/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                {{-- Left: HOMEOCARE Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#16766D] rounded-xl">
                    @if(!empty($siteSettings['logo_path']))
                        <img src="{{ asset('storage/' . $siteSettings['logo_path']) }}" alt="{{ $siteSettings['platform_name'] }}" class="w-9 h-9 rounded-xl object-cover shadow-sm shrink-0">
                    @else
                        <div class="w-9 h-9 rounded-xl bg-[#123F3B] flex items-center justify-center shadow-sm group-hover:bg-[#16766D] transition-colors shrink-0">
                            <svg class="w-5 h-5 text-[#C5A66A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 21c-4.5-2.5-7-6.2-7-10.5C5 6.5 8 3.5 12 3c4 .5 7 3.5 7 7.5 0 4.3-2.5 8-7 10.5z"/>
                                <path d="M12 8v7"/>
                                <path d="M8.5 11.5h7"/>
                            </svg>
                        </div>
                    @endif
                    <div class="leading-tight whitespace-nowrap">
                        <span class="block text-base font-bold tracking-tight text-[#123F3B]">{{ $siteSettings['platform_name'] }}</span>
                        <span class="block text-[10px] font-semibold tracking-wider uppercase text-[#16766D]">{{ $siteSettings['tagline'] }}</span>
                    </div>
                </a>

                {{-- Center: Desktop Navigation Links --}}
                <nav aria-label="Primary Navigation" class="hidden lg:flex items-center justify-center gap-7 text-sm font-medium">
                    <a href="{{ route('home') }}" class="whitespace-nowrap py-1.5 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#16766D] rounded-md {{ request()->routeIs('home') ? 'text-[#16766D] font-semibold' : 'text-[#263632]/80 hover:text-[#123F3B]' }}">Home</a>
                    <a href="{{ route('about') }}" class="whitespace-nowrap py-1.5 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#16766D] rounded-md {{ request()->routeIs('about') ? 'text-[#16766D] font-semibold' : 'text-[#263632]/80 hover:text-[#123F3B]' }}">About</a>
                    <a href="{{ route('how-it-works') }}" class="whitespace-nowrap py-1.5 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#16766D] rounded-md {{ request()->routeIs('how-it-works') ? 'text-[#16766D] font-semibold' : 'text-[#263632]/80 hover:text-[#123F3B]' }}">How It Works</a>
                    <a href="{{ route('doctors.index') }}" class="whitespace-nowrap py-1.5 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#16766D] rounded-md {{ request()->routeIs('doctors.*') ? 'text-[#16766D] font-semibold' : 'text-[#263632]/80 hover:text-[#123F3B]' }}">Find Doctors</a>
                    <a href="{{ route('contact') }}" class="whitespace-nowrap py-1.5 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#16766D] rounded-md {{ request()->routeIs('contact') ? 'text-[#16766D] font-semibold' : 'text-[#263632]/80 hover:text-[#123F3B]' }}">Contact</a>
                </nav>

                {{-- Right: Desktop Login & Register Actions --}}
                <div class="hidden lg:flex items-center gap-2.5 shrink-0">
                    @auth
                        @php
                            $dashboardRoute = match(auth()->user()->role) {
                                'admin' => route('admin.dashboard'),
                                'doctor' => route('doctor.dashboard'),
                                default => route('patient.dashboard'),
                            };
                        @endphp
                        <a href="{{ $dashboardRoute }}" class="inline-flex items-center justify-center h-10 px-4 rounded-xl text-sm font-semibold bg-[#16766D] text-white hover:bg-[#123F3B] shadow-sm transition-colors whitespace-nowrap focus:outline-none focus-visible:ring-2 focus-visible:ring-[#16766D]">
                            My Dashboard
                        </a>
                    @else
                        {{-- Login Dropdown --}}
                        <div class="relative" @click.outside="loginOpen = false">
                            <button @click="loginOpen = !loginOpen; registerOpen = false" :aria-expanded="loginOpen" type="button" class="inline-flex items-center justify-center gap-1.5 h-10 px-4 rounded-xl text-sm font-medium border border-[#123F3B]/20 text-[#123F3B] bg-white hover:bg-[#F7F5EF] transition-colors whitespace-nowrap cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#16766D]">
                                <span>Login</span>
                                <svg class="w-3.5 h-3.5 text-[#123F3B]/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="loginOpen" x-cloak x-transition class="absolute right-0 mt-2 w-48 rounded-2xl bg-white shadow-lg border border-[#123F3B]/10 py-1.5 z-50">
                                <a href="{{ route('patient.login') }}" class="block px-4 py-2 text-sm text-[#263632] hover:bg-[#F7F5EF] hover:text-[#16766D]">Patient Login</a>
                                <a href="{{ route('doctor.login') }}" class="block px-4 py-2 text-sm text-[#263632] hover:bg-[#F7F5EF] hover:text-[#16766D]">Doctor Login</a>
                                <a href="{{ route('admin.login') }}" class="block px-4 py-2 text-xs text-[#263632]/75 border-t border-[#123F3B]/10 mt-1 pt-2 hover:bg-[#F7F5EF] hover:text-[#123F3B]">Admin Portal</a>
                            </div>
                        </div>

                        {{-- Register Dropdown --}}
                        <div class="relative" @click.outside="registerOpen = false">
                            <button @click="registerOpen = !registerOpen; loginOpen = false" :aria-expanded="registerOpen" type="button" class="inline-flex items-center justify-center gap-1.5 h-10 px-4 rounded-xl text-sm font-semibold bg-[#16766D] text-white hover:bg-[#123F3B] shadow-sm transition-colors whitespace-nowrap cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#16766D]">
                                <span>Register</span>
                                <svg class="w-3.5 h-3.5 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="registerOpen" x-cloak x-transition class="absolute right-0 mt-2 w-52 rounded-2xl bg-white shadow-lg border border-[#123F3B]/10 py-1.5 z-50">
                                <a href="{{ route('patient.register') }}" class="block px-4 py-2 text-sm text-[#263632] hover:bg-[#F7F5EF] hover:text-[#16766D]">Patient Registration</a>
                                <a href="{{ route('doctors.register') }}" class="block px-4 py-2 text-sm font-medium text-[#123F3B] hover:bg-[#F7F5EF] hover:text-[#16766D]">Join as a Doctor</a>
                            </div>
                        </div>
                    @endauth
                </div>

                {{-- Mobile Menu Toggle --}}
                <button @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen" type="button" class="lg:hidden inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-xl text-[#123F3B] hover:bg-[#F7F5EF] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#16766D]" aria-label="Toggle Menu">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div x-show="mobileOpen" x-cloak x-transition class="lg:hidden border-t border-[#123F3B]/10 bg-white px-4 py-4 space-y-1">
            <a href="{{ route('home') }}" class="flex items-center min-h-[44px] px-3.5 rounded-xl text-sm font-medium {{ request()->routeIs('home') ? 'bg-[#F7F5EF] text-[#16766D] font-semibold' : 'text-[#263632]' }}">Home</a>
            <a href="{{ route('about') }}" class="flex items-center min-h-[44px] px-3.5 rounded-xl text-sm font-medium {{ request()->routeIs('about') ? 'bg-[#F7F5EF] text-[#16766D] font-semibold' : 'text-[#263632]' }}">About</a>
            <a href="{{ route('how-it-works') }}" class="flex items-center min-h-[44px] px-3.5 rounded-xl text-sm font-medium {{ request()->routeIs('how-it-works') ? 'bg-[#F7F5EF] text-[#16766D] font-semibold' : 'text-[#263632]' }}">How It Works</a>
            <a href="{{ route('doctors.index') }}" class="flex items-center min-h-[44px] px-3.5 rounded-xl text-sm font-medium {{ request()->routeIs('doctors.*') ? 'bg-[#F7F5EF] text-[#16766D] font-semibold' : 'text-[#263632]' }}">Find Doctors</a>
            <a href="{{ route('contact') }}" class="flex items-center min-h-[44px] px-3.5 rounded-xl text-sm font-medium {{ request()->routeIs('contact') ? 'bg-[#F7F5EF] text-[#16766D] font-semibold' : 'text-[#263632]' }}">Contact</a>

            <div class="pt-3 mt-2 border-t border-[#123F3B]/10 space-y-2">
                @auth
                    <a href="{{ $dashboardRoute }}" class="flex items-center justify-center min-h-[44px] w-full px-4 rounded-xl text-sm font-semibold bg-[#16766D] text-white">My Dashboard</a>
                @else
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('patient.login') }}" class="flex items-center justify-center min-h-[44px] px-3 rounded-xl text-sm font-medium border border-[#123F3B]/20 text-[#123F3B]">Patient Login</a>
                        <a href="{{ route('doctor.login') }}" class="flex items-center justify-center min-h-[44px] px-3 rounded-xl text-sm font-medium border border-[#123F3B]/20 text-[#123F3B]">Doctor Login</a>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('patient.register') }}" class="flex items-center justify-center min-h-[44px] px-3 rounded-xl text-sm font-semibold bg-[#16766D] text-white">Patient Register</a>
                        <a href="{{ route('doctors.register') }}" class="flex items-center justify-center min-h-[44px] px-3 rounded-xl text-sm font-semibold bg-[#123F3B] text-white">Join as Doctor</a>
                    </div>
                    <a href="{{ route('admin.login') }}" class="flex items-center justify-center min-h-[40px] w-full text-xs font-medium text-[#263632]/70 hover:text-[#123F3B]">Admin Portal</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-[#123F3B] text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#C5A66A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 21c-4.5-2.5-7-6.2-7-10.5C5 6.5 8 3.5 12 3c4 .5 7 3.5 7 7.5 0 4.3-2.5 8-7 10.5z"/>
                                <path d="M12 8v7"/>
                                <path d="M8.5 11.5h7"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-base tracking-tight">{{ $siteSettings['platform_name'] }}</h3>
                            <p class="text-xs text-[#C5A66A] uppercase tracking-wider">{{ $siteSettings['tagline'] }}</p>
                        </div>
                    </div>
                    <p class="text-sm text-white/75 leading-relaxed">
                        Connecting patients across Pakistan with homeopathic practitioners, trusted clinics, and authentic homeopathic medical stores.
                    </p>
                    <p class="text-xs text-white/70">
                        {{ $siteSettings['contact_email'] }} &bull; {{ $siteSettings['contact_phone'] }}
                    </p>
                </div>

                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-[#C5A66A] mb-4">Directory</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        <li><a href="{{ route('doctors.index') }}" class="hover:text-white transition-colors">Find a Doctor</a></li>
                        <li><a href="{{ route('clinics.index') }}" class="hover:text-white transition-colors">Clinics & Medical Centers</a></li>
                        <li><a href="{{ route('stores.index') }}" class="hover:text-white transition-colors">Homeopathic Stores</a></li>
                        <li><a href="{{ route('doctors.register') }}" class="hover:text-white transition-colors">Doctor Registration</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-[#C5A66A] mb-4">Major Cities</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        <li><a href="{{ route('doctors.index', ['city' => 'Karachi']) }}" class="hover:text-white transition-colors">Karachi</a></li>
                        <li><a href="{{ route('doctors.index', ['city' => 'Lahore']) }}" class="hover:text-white transition-colors">Lahore</a></li>
                        <li><a href="{{ route('doctors.index', ['city' => 'Islamabad']) }}" class="hover:text-white transition-colors">Islamabad</a></li>
                        <li><a href="{{ route('doctors.index', ['city' => 'Rawalpindi']) }}" class="hover:text-white transition-colors">Rawalpindi & Multan</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-[#C5A66A] mb-4">Platform</h4>
                    <ul class="space-y-2.5 text-sm text-white/80">
                        <li><a href="{{ route('how-it-works') }}" class="hover:text-white transition-colors">How It Works</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About HOMEOCARE</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact & FAQ</a></li>
                        <li><a href="{{ route('privacy-policy') }}" class="hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="{{ route('terms-and-conditions') }}" class="hover:text-white transition-colors">Terms & Conditions</a></li>
                        <li><a href="{{ route('admin.dashboard') }}" class="hover:text-white transition-colors">Admin Portal</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-white/10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-white/75">
                <div>
                    <p>&copy; {{ date('Y') }} {{ $siteSettings['platform_name'] }}.</p>
                    <p class="mt-1 text-white/65">Sample records are clearly marked as Demo Data. NCH registration verification is managed separately by administrators.</p>
                </div>
                <div class="text-left sm:text-right">
                    <p class="font-semibold text-white">Created by farhana Aamir</p>
                    <a href="mailto:farzunmir@gmail.com" class="text-[#C5A66A] hover:underline">farzunmir@gmail.com</a>
                </div>
            </div>
        </div>
    </footer>

    @livewireScripts

    {{-- PWA Install Prompt & Service Worker Registration --}}
    <div id="pwa-install-banner" class="hidden fixed bottom-4 left-4 right-4 sm:left-auto sm:right-6 sm:max-w-sm z-50 bg-[#123F3B] text-white rounded-2xl p-4 shadow-xl border border-[#C5A66A]/40">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-sm font-bold text-white">Install HOMEOCARE App</p>
                <p id="pwa-install-text" class="text-xs text-white/80 mt-0.5">Add HOMEOCARE Pakistan to your home screen for quick access.</p>
            </div>
            <button type="button" id="pwa-dismiss-btn" class="text-white/70 hover:text-white text-xs font-semibold cursor-pointer">Dismiss</button>
        </div>
        <div class="mt-3 flex gap-2">
            <button type="button" id="pwa-install-btn" class="hidden px-4 py-2 rounded-xl bg-[#C5A66A] text-[#123F3B] text-xs font-bold cursor-pointer">Install Now</button>
        </div>
    </div>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/sw.js', { updateViaCache: 'none' }).catch(function () {});
            });
        }

        (function () {
            let deferredPrompt = null;
            const banner = document.getElementById('pwa-install-banner');
            const installBtn = document.getElementById('pwa-install-btn');
            const dismissBtn = document.getElementById('pwa-dismiss-btn');
            const textEl = document.getElementById('pwa-install-text');
            const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

            if (!banner || isStandalone || localStorage.getItem('homeocare_pwa_dismissed') === '1') return;

            window.addEventListener('beforeinstallprompt', function (e) {
                e.preventDefault();
                deferredPrompt = e;
                installBtn.classList.remove('hidden');
                banner.classList.remove('hidden');
            });

            window.addEventListener('appinstalled', function () {
                deferredPrompt = null;
                banner.classList.add('hidden');
                localStorage.setItem('homeocare_pwa_dismissed', '1');
            });

            installBtn?.addEventListener('click', async function () {
                if (!deferredPrompt) return;
                deferredPrompt.prompt();
                await deferredPrompt.userChoice;
                deferredPrompt = null;
                banner.classList.add('hidden');
            });

            // iOS Safari Add to Home Screen guidance
            const isIos = /iphone|ipad|ipod/i.test(window.navigator.userAgent);
            const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone;
            if (isIos && !isStandalone) {
                textEl.textContent = 'On iOS Safari, tap Share and then "Add to Home Screen" to install HOMEOCARE.';
                banner.classList.remove('hidden');
            }

            dismissBtn?.addEventListener('click', function () {
                banner.classList.add('hidden');
                localStorage.setItem('homeocare_pwa_dismissed', '1');
            });
        })();

        // Unsaved Form Data Protection for portal & submission forms
        (function () {
            const path = window.location.pathname;
            const isPortal = path.startsWith('/admin') || path.startsWith('/doctor') || path.startsWith('/patient');
            let formDirty = false;

            const isTrackedForm = (form) => {
                if (!form || form.hasAttribute('data-ignore-unsaved')) return false;
                return isPortal || form.hasAttribute('data-track-unsaved');
            };

            document.addEventListener('input', function (e) {
                const form = e.target?.closest?.('form');
                if (isTrackedForm(form)) {
                    formDirty = true;
                }
            });

            document.addEventListener('change', function (e) {
                const form = e.target?.closest?.('form');
                if (isTrackedForm(form)) {
                    formDirty = true;
                }
            });

            document.addEventListener('submit', function () {
                formDirty = false;
            });

            window.addEventListener('beforeunload', function (e) {
                if (!formDirty) return;
                e.preventDefault();
                e.returnValue = '';
            });

            document.addEventListener('click', function (e) {
                const link = e.target?.closest?.('a[href]');
                if (!link || !formDirty) return;
                if (link.target === '_blank' || link.getAttribute('href')?.startsWith('#')) return;
                if (!window.confirm('You have unsaved changes. Leave this page without saving?')) {
                    e.preventDefault();
                } else {
                    formDirty = false;
                }
            });
        })();
    </script>
</body>
</html>
