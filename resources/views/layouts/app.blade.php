<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $metaTitle ?? \App\Models\SiteSetting::getValue('seo_title', config('campus.name') . ' | ' . config('campus.tagline')) }}</title>
    <meta name="description" content="{{ $metaDescription ?? \App\Models\SiteSetting::getValue('seo_description', config('campus.affiliation')) }}">
    <meta name="keywords" content="{{ \App\Models\SiteSetting::getValue('seo_keywords', config('campus.name')) }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('campus.name') }}">
    <meta property="og:title" content="{{ $metaTitle ?? config('campus.name') }}">
    <meta property="og:description" content="{{ $metaDescription ?? config('campus.affiliation') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/vbc-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        @keyframes ticker {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-ticker {
            display: flex;
            width: max-content;
            animation: ticker 32s linear infinite;
        }
        .animate-ticker:hover {
            animation-play-state: paused;
        }
        .reveal {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 700ms cubic-bezier(0.19, 1, 0.22, 1), transform 700ms cubic-bezier(0.19, 1, 0.22, 1);
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-delay-1 { transition-delay: 100ms; }
        .reveal-delay-2 { transition-delay: 200ms; }
        .reveal-delay-3 { transition-delay: 300ms; }
    </style>

    @if(config('campus.google_ads_id'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('campus.google_ads_id') }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ config('campus.google_ads_id') }}');
        </script>
    @endif

    @stack('head')
</head>
<body class="bg-white text-[#333333] font-sans antialiased selection:bg-[#901820] selection:text-white">

    {{-- Top Sticky Navbar --}}
    @php
        $siteLogo = \App\Models\SiteSetting::getValue('campus_logo', 'images/vbc-logo.png');
        $siteName = \App\Models\SiteSetting::getValue('campus_name', config('campus.name'));
        $siteWhatsapp = \App\Models\SiteSetting::getValue('campus_whatsapp', config('campus.whatsapp'));
        $ticker1 = \App\Models\SiteSetting::getValue('ticker_1', 'Admissions Open 2027–28 — Book a Campus Visit at Vellore');
        $ticker2 = \App\Models\SiteSetting::getValue('ticker_2', 'Celebrating Board & Competitive Exam Achievers (IIT-JEE, NEET & Olympiads)');
        $ticker3 = \App\Models\SiteSetting::getValue('ticker_3', 'Explore Campus Life: 78 Classrooms, 6 Laboratories & Smart Classrooms');
    @endphp
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#F3E8E2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset($siteLogo) }}" alt="{{ $siteName }}" class="h-12 md:h-14 w-auto object-contain">
            </a>

            <nav class="hidden lg:flex items-center gap-6 text-[11px] font-semibold uppercase tracking-[0.14em] text-[#333333]">
                @php
                    $navItems = [
                        ['route' => 'home', 'label' => 'Home'],
                        ['route' => 'about', 'label' => 'About'],
                        ['route' => 'academics', 'label' => 'Academics'],
                        ['route' => 'skill-development', 'label' => 'Skill Development'],
                        ['route' => 'gallery', 'label' => 'Gallery'],
                        ['route' => 'blog', 'label' => 'Blog'],
                        ['route' => 'disclosure', 'label' => 'Disclosure'],
                        ['route' => 'admissions', 'label' => 'Admissions'],
                        ['route' => 'contact', 'label' => 'Contact'],
                    ];
                @endphp
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="py-1 border-b-2 transition {{ request()->routeIs($item['route']) ? 'text-[#901820] border-[#E88820]' : 'border-transparent hover:text-[#901820] hover:border-[#E88820]' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('enquire') }}"
                   class="hidden sm:inline-flex items-center gap-1.5 rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-5 py-2.5 text-[11px] font-semibold uppercase tracking-[0.18em] transition shadow-sm">
                    Apply Now →
                </a>
                <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                        class="lg:hidden p-2 rounded-sm border border-[#F3E8E2] text-[#901820]" aria-label="Toggle Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden lg:hidden border-t border-[#F3E8E2] bg-[#FFF8F1] px-4 py-4 space-y-2">
            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}" class="block py-2 text-xs font-semibold uppercase tracking-widest {{ request()->routeIs($item['route']) ? 'text-[#901820]' : 'text-[#333333]' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ route('enquire') }}" class="block text-center rounded-sm bg-[#E88820] text-white py-2.5 text-xs font-semibold uppercase tracking-widest mt-2">
                Apply Now →
            </a>
        </div>
    </header>

    {{-- Latest Updates Ticker --}}
    <div class="bg-[#901820] text-white text-xs py-2 overflow-hidden border-b border-[#6E1118]">
        <div class="animate-ticker whitespace-nowrap">
            @for($i = 0; $i < 2; $i++)
                <div class="flex items-center gap-10 px-6">
                    <a href="{{ route('enquire') }}" class="hover:text-[#E88820] transition font-medium">
                        <span class="inline-block w-2 h-2 rounded-full bg-[#DC2626] mr-2 animate-pulse"></span>
                        {{ $ticker1 }}
                    </a>
                    <span class="text-white/40">|</span>
                    <a href="{{ route('achievements') }}" class="hover:text-[#E88820] transition font-medium">
                        {{ $ticker2 }}
                    </a>
                    <span class="text-white/40">|</span>
                    <a href="{{ route('gallery') }}" class="hover:text-[#E88820] transition font-medium">
                        {{ $ticker3 }}
                    </a>
                    <span class="text-white/40">|</span>
                </div>
            @endfor
        </div>
    </div>

    <main>
        @yield('content')
    </main>

    {{-- 3-Column Maroon Footer --}}
    @php
        $footerMission = \App\Models\SiteSetting::getValue('footer_mission', config('campus.name') . ' blends rigorous CBSE academics with integrated IIT-JEE, NEET & Olympiad foundation and holistic character development.');
        $footerAddress = \App\Models\SiteSetting::getValue('footer_address', config('campus.address'));
        $footerPhones = \App\Models\SiteSetting::getValue('footer_phones', implode(' / ', config('campus.phones')));
        $footerEmail = \App\Models\SiteSetting::getValue('footer_email', config('campus.email'));
        $footerFb = \App\Models\SiteSetting::getValue('footer_facebook', config('campus.social.facebook'));
        $footerIg = \App\Models\SiteSetting::getValue('footer_instagram', config('campus.social.instagram'));
        $footerYt = \App\Models\SiteSetting::getValue('footer_youtube', config('campus.social.youtube'));
    @endphp
    <footer class="bg-[#6E1118] text-white/80 pt-16 pb-10 border-t-4 border-[#E88820]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 pb-12 border-b border-white/15">
                {{-- Column 1: Brand & Newsletter --}}
                <div>
                    <div class="inline-block bg-white rounded-sm p-2.5 mb-5">
                        <img src="{{ asset('images/vbc-logo.png') }}" alt="{{ config('campus.name') }}" class="h-12 w-auto">
                    </div>
                    <p class="text-sm leading-relaxed text-white/80 mb-5">
                        {{ $footerMission }}
                    </p>
                    <form id="footer-subscribe-form" onsubmit="submitFooterSubscribe(event, this)" class="flex gap-2">
                        @csrf
                        <input type="email" name="email" required placeholder="Your email for campus updates"
                               class="w-full rounded-sm bg-white/10 border border-white/20 px-3 py-2 text-xs text-white placeholder:text-white/50 focus:outline-none focus:border-[#E88820]">
                        <button type="submit" class="shrink-0 rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-4 py-2 text-xs font-semibold uppercase tracking-wider cursor-pointer">
                            Subscribe
                        </button>
                    </form>
                </div>

                {{-- Column 2: Explore --}}
                <div>
                    <h4 class="font-serif text-lg font-semibold text-white mb-5">Explore</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-[#E88820] transition">About</a></li>
                        <li><a href="{{ route('academics') }}" class="hover:text-[#E88820] transition">Academics</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-[#E88820] transition">Gallery</a></li>
                        <li><a href="{{ route('blog') }}" class="hover:text-[#E88820] transition">Weekly Blog</a></li>
                        <li><a href="{{ route('achievements') }}" class="hover:text-[#E88820] transition">Achievements</a></li>
                        <li><a href="{{ route('disclosure') }}" class="hover:text-[#E88820] transition">Disclosure</a></li>
                        <li><a href="{{ route('admissions') }}" class="hover:text-[#E88820] transition">Admissions</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-[#E88820] transition">Contact</a></li>
                    </ul>
                </div>

                {{-- Column 3: Contact --}}
                <div>
                    <h4 class="font-serif text-lg font-semibold text-white mb-5">Contact Vellore Campus</h4>
                    <p class="text-sm leading-relaxed mb-3">{{ $footerAddress }}</p>
                    <p class="text-sm mb-1">{{ $footerPhones }}</p>
                    <p class="text-sm mb-4">
                        <a href="mailto:{{ $footerEmail }}" class="hover:text-[#E88820] transition">{{ $footerEmail }}</a>
                    </p>
                    <a href="{{ config('campus.google_maps_url') }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#E88820] hover:text-white transition">
                        Open in Google Maps →
                    </a>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/60">
                <div class="flex flex-wrap items-center gap-4">
                    <p>&copy; {{ date('Y') }} {{ \App\Models\SiteSetting::getValue('campus_name', config('campus.name')) }}. All Rights Reserved.</p>
                    <span class="text-white/30">|</span>
                    <a href="{{ route('privacy-policy') }}" class="hover:text-[#E88820] transition">Privacy Policy</a>
                    <span class="text-white/30">|</span>
                    <a href="{{ route('terms-and-conditions') }}" class="hover:text-[#E88820] transition">Terms &amp; Conditions</a>
                </div>
                <div class="flex items-center gap-5">
                    @if($footerFb)<a href="{{ $footerFb }}" target="_blank" rel="noopener" class="hover:text-[#E88820]">Facebook</a>@endif
                    @if($footerIg)<a href="{{ $footerIg }}" target="_blank" rel="noopener" class="hover:text-[#E88820]">Instagram</a>@endif
                    @if($footerYt)<a href="{{ $footerYt }}" target="_blank" rel="noopener" class="hover:text-[#E88820]">YouTube</a>@endif
                </div>
            </div>
        </div>
    </footer>

    {{-- Floating Conversion Widgets --}}
    <div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 flex items-center gap-2.5">
        <a href="https://wa.me/{{ $siteWhatsapp }}?text={{ urlencode('Hello, I would like to know more about admissions at ' . $siteName . '.') }}"
           target="_blank" rel="noopener" aria-label="Chat on WhatsApp"
           class="flex items-center justify-center w-12 h-12 rounded-full bg-[#25D366] text-white shadow-lg hover:scale-105 transition">
            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.81 14.08c-.24.68-1.41 1.3-1.95 1.38-.51.08-1.15.11-1.86-.12-.43-.14-.98-.33-1.69-.64-2.97-1.28-4.91-4.27-5.06-4.47-.15-.2-1.21-1.61-1.21-3.07 0-1.46.77-2.18 1.04-2.48.27-.3.59-.37.79-.37h.57c.18 0 .43-.07.67.51.24.59.84 2.05.91 2.2.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.38-.45.51-.15.15-.3.31-.13.61.17.3.77 1.27 1.65 2.05 1.13 1.01 2.09 1.32 2.39 1.47.3.15.47.12.64-.07.17-.2.74-.86.94-1.16.2-.3.4-.25.67-.15.27.1 1.73.82 2.03.97.3.15.5.22.57.34.07.12.07.7-.17 1.38z"/></svg>
        </a>

        <button type="button" onclick="if (typeof openHomeAdmissionPopup === 'function') { openHomeAdmissionPopup(); } else { document.getElementById('quick-enquiry-modal').classList.remove('hidden'); }"
                class="flex items-center gap-2 rounded-full bg-[#901820] hover:bg-[#6E1118] text-white px-5 py-3 text-xs font-semibold uppercase tracking-wider shadow-xl border border-[#E88820]/60 cursor-pointer transition">
            <span class="w-2.5 h-2.5 rounded-full bg-[#DC2626] animate-ping"></span>
            <span>Admissions Open 2027–28 · Apply Now</span>
        </button>
    </div>

    {{-- Quick Enquiry Modal --}}
    <div id="quick-enquiry-modal" class="hidden fixed inset-0 z-[60] bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="relative w-full max-w-xl">
            <button type="button" onclick="document.getElementById('quick-enquiry-modal').classList.add('hidden')"
                    class="absolute -top-3 -right-3 w-9 h-9 rounded-full bg-[#901820] text-white font-bold shadow-lg flex items-center justify-center cursor-pointer z-10" aria-label="Close">
                &times;
            </button>
            <x-zoho-webform heading="Quick Admissions Enquiry" subheading="Admissions Open 2027–28 · Vellore Campus" :compact="true" />
        </div>
    </div>

    <script src="{{ asset('js/attribution.js') }}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const els = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) {
                els.forEach(function (el) { el.classList.add('is-visible'); });
                return;
            }
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            els.forEach(function (el) { observer.observe(el); });
        });

        function submitFooterSubscribe(event, form) {
            event.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const emailInput = form.querySelector('input[name="email"]');
            const token = form.querySelector('input[name="_token"]')?.value || '';
            btn.disabled = true;
            btn.textContent = 'Saving...';

            fetch('{{ route('newsletter.subscribe') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ email: emailInput.value })
            }).then(function (res) {
                if (res.ok) {
                    btn.textContent = 'Subscribed ✓';
                    emailInput.value = '';
                } else {
                    btn.textContent = 'Try Again';
                    btn.disabled = false;
                }
            }).catch(function () {
                btn.textContent = 'Try Again';
                btn.disabled = false;
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
