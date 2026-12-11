@extends('layouts.app')

@push('head')
@php
    $cid = $campusId ?? \App\Services\CampusContext::currentId();
    $gsHead = fn (string $k, ?string $d = '') => \App\Models\SiteSetting::getValue($k, $d, $cid);
    $schoolSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'School',
        'name' => $gsHead('campus_name', config('campus.name')),
        'url' => url('/'),
        'logo' => asset($gsHead('campus_logo', 'images/vbc-logo.png')),
        'description' => $gsHead('seo_description', config('campus.affiliation')),
        'email' => $gsHead('footer_email', config('campus.email')),
        'telephone' => $gsHead('footer_phones', config('campus.phones')[0] ?? ''),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $gsHead('footer_address', config('campus.address')),
            'addressLocality' => $gsHead('seo_city', 'Vellore'),
            'addressRegion' => $gsHead('seo_state', 'Tamil Nadu'),
            'addressCountry' => 'IN',
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schoolSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    @php
        $cid = $campusId ?? null;
        $gs = fn (string $k, ?string $d = '') => \App\Models\SiteSetting::getValue($k, $d, $cid);
        $bannerSlides = (isset($banners) && $banners->isNotEmpty())
            ? $banners->map(fn ($b) => ['src' => asset($b->image_path), 'alt' => $b->title ?: 'Campus Banner', 'url' => $b->link_url])->all()
            : collect(['achiever-1.jpg', 'achiever-2.jpg', 'achiever-3.jpg'])->map(fn ($f, $i) => ['src' => asset('images/' . $f), 'alt' => 'Velammal Bodhi Campus Achievers Banner ' . ($i + 1), 'url' => null])->all();
        $bannerCount = count($bannerSlides);
    @endphp
    {{-- 0. Recent Achievers Banner Carousel --}}
    <section aria-label="Recent achievers" class="relative bg-[#FFF8F1] border-b border-[#F3E8E2] overflow-hidden reveal">
        <div class="relative w-full h-[220px] sm:h-[340px] md:h-[420px] lg:h-[480px] overflow-hidden" id="achiever-carousel" data-total-slides="{{ $bannerCount }}">
            <div id="achiever-track" class="flex h-full transition-transform duration-700 ease-out">
                @foreach($bannerSlides as $slide)
                    <div class="w-full h-full shrink-0 flex items-center justify-center bg-[#FFF8F1] px-2 sm:px-6">
                        @if($slide['url'])
                            <a href="{{ $slide['url'] }}" target="_blank" rel="noopener" class="w-full h-full flex items-center justify-center">
                                <img src="{{ $slide['src'] }}" alt="{{ $slide['alt'] }}" class="w-full h-full object-contain">
                            </a>
                        @else
                            <img src="{{ $slide['src'] }}" alt="{{ $slide['alt'] }}" class="w-full h-full object-contain">
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Prev / Next Controls --}}
            <button type="button" onclick="moveAchieverSlide(-1)" aria-label="Previous achievement"
                    class="absolute left-2 sm:left-5 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-[#901820]/90 hover:bg-[#901820] text-white flex items-center justify-center shadow-lg transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <button type="button" onclick="moveAchieverSlide(1)" aria-label="Next achievement"
                    class="absolute right-2 sm:right-5 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-[#901820]/90 hover:bg-[#901820] text-white flex items-center justify-center shadow-lg transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            {{-- Bottom Counter & Dots --}}
            <div class="absolute bottom-2.5 sm:bottom-4 inset-x-4 sm:inset-x-8 flex items-center justify-between pointer-events-none">
                <span id="achiever-counter" class="pointer-events-auto rounded-full bg-white/90 border border-[#F3E8E2] px-3 py-1 text-[11px] font-semibold tracking-widest text-[#901820] shadow-sm">
                    01 / {{ str_pad((string) $bannerCount, 2, '0', STR_PAD_LEFT) }}
                </span>
                <div class="pointer-events-auto flex items-center gap-2 bg-white/90 border border-[#F3E8E2] rounded-full px-3 py-1.5 shadow-sm">
                    @for($i = 0; $i < $bannerCount; $i++)
                        <button type="button" onclick="goToAchieverSlide({{ $i }})"
                                data-achiever-dot="{{ $i }}"
                                aria-label="Go to achiever banner {{ $i + 1 }}"
                                class="h-2 rounded-full transition-all duration-300 cursor-pointer {{ $i === 0 ? 'w-6 bg-[#901820]' : 'w-2 bg-[#901820]/30' }}"></button>
                    @endfor
                </div>
            </div>
        </div>
    </section>

    {{-- 1. Hero Section --}}
    <section class="relative bg-[#FFF8F1] border-b border-[#F3E8E2] py-14 md:py-20 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 reveal">
                <div class="flex items-center gap-3 mb-4">
                    <span class="h-px w-10 bg-[#E88820]"></span>
                    <span class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#901820]">
                        {{ $gs('hero_eyebrow', 'CBSE Affiliated · Residential & Co-Educational · Vellore') }}
                    </span>
                </div>
                <h1 class="font-serif text-4xl sm:text-5xl md:text-6xl font-bold text-[#901820] leading-[1.06] mb-5">
                    {{ $gs('hero_title', 'Where Wisdom') }} <br>
                    <em class="italic text-[#E88820] font-semibold">{{ $gs('hero_title_italic', 'Meets Ambition.') }}</em>
                </h1>
                <p class="text-base md:text-lg text-[#404040] leading-relaxed max-w-2xl mb-8">
                    {{ $gs('hero_subtitle', config('campus.name') . ' blends rigorous CBSE academics with integrated IIT-JEE, NEET & Olympiad foundation from Grade VI+, nurturing confident, compassionate global leaders.') }}
                </p>
                <div class="flex flex-wrap items-center gap-4">
                    <button type="button" onclick="openHomeAdmissionPopup()"
                       class="rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-7 py-3.5 text-xs font-semibold uppercase tracking-[0.18em] transition shadow-md cursor-pointer">
                        Apply for Admission 2027–28 →
                    </button>
                    <a href="{{ route('academics') }}"
                       class="rounded-sm bg-[#901820] hover:bg-[#6E1118] text-white px-7 py-3.5 text-xs font-semibold uppercase tracking-[0.18em] transition shadow-md">
                        Explore Curriculum →
                    </a>
                    <a href="{{ route('gallery') }}"
                       class="rounded-sm border border-[#901820] text-[#901820] hover:bg-[#901820]/5 px-7 py-3.5 text-xs font-semibold uppercase tracking-[0.18em] transition">
                        Tour the Campus
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 reveal reveal-delay-2">
                <x-zoho-webform heading="Admissions Open 2027–28" subheading="Book a campus visit or request a callback from Vellore Admissions." :compact="true" />
            </div>
        </div>
    </section>

    {{-- 2. The Bodhi Distinction (3 Pillars) --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12 reveal">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">The Distinction</p>
                    <h2 class="font-serif text-3xl md:text-4xl font-bold text-[#901820]">The Bodhi Distinction</h2>
                </div>
                <span class="font-serif italic text-xl text-[#E88820]">Since 1986</span>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <a href="{{ route('academics') }}" class="reveal reveal-delay-1 group rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] p-7 hover:border-[#E88820] hover:shadow-lg transition">
                    <span class="inline-block text-[10px] font-semibold uppercase tracking-widest bg-[#901820] text-white px-3 py-1 rounded-sm mb-4">Academic Rigor</span>
                    <h3 class="font-serif text-2xl font-bold text-[#901820] mb-3 group-hover:text-[#E88820] transition">CBSE + Competitive Foundation</h3>
                    <p class="text-sm text-[#404040] leading-relaxed">
                        A comprehensive CBSE curriculum from Pre-KG to Grade XII, with specialised IIT-JEE, NEET &amp; Olympiad foundation starting from Grade VI+.
                    </p>
                </a>

                <a href="{{ route('skill-development') }}" class="reveal reveal-delay-2 group rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] p-7 hover:border-[#E88820] hover:shadow-lg transition">
                    <span class="inline-block text-[10px] font-semibold uppercase tracking-widest bg-[#901820] text-white px-3 py-1 rounded-sm mb-4">Holistic Growth</span>
                    <h3 class="font-serif text-2xl font-bold text-[#901820] mb-3 group-hover:text-[#E88820] transition">Beyond the Classroom</h3>
                    <p class="text-sm text-[#404040] leading-relaxed">
                        STEM, Nature Club, Competitive Exams, Life Skills, Fitness, Creative Skills, Music, and Design — nurturing critical thinking and resilience.
                    </p>
                </a>

                <a href="{{ route('skill-development') }}#sports" class="reveal reveal-delay-3 group rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] p-7 hover:border-[#E88820] hover:shadow-lg transition">
                    <span class="inline-block text-[10px] font-semibold uppercase tracking-widest bg-[#901820] text-white px-3 py-1 rounded-sm mb-4">Sports &amp; Athletics</span>
                    <h3 class="font-serif text-2xl font-bold text-[#901820] mb-3 group-hover:text-[#E88820] transition">Bodhi Sports Excellence</h3>
                    <p class="text-sm text-[#404040] leading-relaxed">
                        Where Dreams Take the Field — structured coaching, inclusive athletic programmes, and inter-school competitions led by expert coaches.
                    </p>
                </a>
            </div>
        </div>
    </section>

    {{-- 3. Holistic Growth & Campus Proof Strip --}}
    @php
        $dynamicStats = [
            ['value' => $gs('stat_1_value', '78'), 'label' => $gs('stat_1_label', 'Classrooms')],
            ['value' => $gs('stat_2_value', '6'), 'label' => $gs('stat_2_label', 'Laboratories')],
            ['value' => $gs('stat_3_value', '850+'), 'label' => $gs('stat_3_label', 'Students')],
            ['value' => $gs('stat_4_value', '40 yrs'), 'label' => $gs('stat_4_label', 'Of Excellence')],
        ];
    @endphp
    <section class="py-16 bg-[#333333] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                @foreach($dynamicStats as $index => $stat)
                    @php
                        preg_match('/^(\d+)(.*)$/', trim($stat['value']), $matches);
                        $countTarget = $matches[1] ?? '0';
                        $countSuffix = $matches[2] ?? '';
                    @endphp
                    <div class="reveal reveal-delay-{{ ($index % 3) + 1 }}">
                        <div class="font-serif text-4xl md:text-5xl font-bold text-[#E88820] mb-2"
                             data-count-up
                             data-count-target="{{ $countTarget }}"
                             data-count-suffix="{{ $countSuffix }}">{{ $stat['value'] }}</div>
                        <div class="w-8 h-px bg-white/30 mx-auto mb-2"></div>
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-white/80">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Leadership Messages ("Since 1986") --}}
    <section class="py-20 bg-[#FFF8F1]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="mb-12 reveal">
                <div class="flex items-center gap-3 mb-2">
                    <span class="h-px w-10 bg-[#E88820]"></span>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#901820]">Leadership · Since 1986</p>
                </div>
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-[#901820]">Messages from our leaders.</h2>
            </div>

            @php
                $leaders = [
                    [
                        'role' => "Chairman's message",
                        'name' => 'Shri M. V. Muthuramalingam',
                        'image' => asset('images/' . rawurlencode('chairman sir - Shri M. V. Muthuramalingam.jpg')),
                        'quote' => 'Education is not preparation for life itself.',
                        'body' => 'Good education is always constructive — it constructs and reconstructs existing norms and leads to a better future. We must have a strategy for the holistic development of each child, turning them into global citizens capable of coping with any situation and resetting their own benchmarks.',
                    ],
                    [
                        'role' => "Director's message",
                        'name' => 'Shri M.V.M. Sasikumar',
                        'image' => asset('images/' . rawurlencode('Director sir - Shri M.V.M. Sasikumar.jpg')),
                        'quote' => 'You were born to win, but to be a winner, you must plan to win, prepare to win and expect to win.',
                        'body' => 'Velammal is committed to play a key role in shaping the future of the world by grooming the future citizens. We aim to provide not just basic education but to spot the talented and nurture it.',
                    ],
                    [
                        'role' => 'Director — Academics',
                        'name' => 'Smt. Geethanjali Sasikumar',
                        'image' => asset('images/' . rawurlencode('Director — Academics - Smt. Geethanjali Sasikumar.jpg')),
                        'quote' => 'Excellence is always the result of high intention, sincere efforts, intelligent direction and skillful execution.',
                        'body' => 'Our ultimate aim is to groom students in a comprehensive learning environment. With the cooperation of parents, students and the teaching fraternity, our goals can be achieved.',
                    ],
                ];
            @endphp

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($leaders as $index => $leader)
                    <article class="reveal reveal-delay-{{ $index + 1 }} bg-white rounded-sm border border-[#F3E8E2] shadow-md overflow-hidden flex flex-col group">
                        <div class="aspect-[4/5] w-full overflow-hidden bg-[#F3E8E2]">
                            <img src="{{ $leader['image'] }}"
                                 alt="{{ $leader['name'] }} — {{ $leader['role'] }}"
                                 class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                        </div>
                        <div class="border-t-4 border-[#E88820] p-7 flex-1 flex flex-col">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#E88820] mb-1">{{ $leader['role'] }}</p>
                            <h3 class="font-serif text-2xl font-bold text-[#901820] mb-4">{{ $leader['name'] }}</h3>
                            <svg class="w-6 h-6 text-[#E88820] mb-3 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 11H6a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v6c0 2.667-1.333 4.333-4 5m14-7h-4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v6c0 2.667-1.333 4.333-4 5"/>
                            </svg>
                            <p class="font-semibold text-sm text-[#333333] mb-3 leading-snug">"{{ $leader['quote'] }}"</p>
                            <p class="text-sm text-[#404040] leading-relaxed">{{ $leader['body'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Video Testimonials (Recent @VelammalBodhiCampusoff YouTube Embeds) --}}
    <section class="py-20 bg-white border-b border-[#F3E8E2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid lg:grid-cols-12 gap-8 items-end mb-12 reveal">
                <div class="lg:col-span-5">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Voices That Inspire</p>
                    <p class="text-sm md:text-base text-[#404040] leading-relaxed">
                        Voices speak volumes. Listen to our students and parents share their memorable journeys of mentorship, foundation coaching, and success at Velammal Bodhi Campus.
                    </p>
                </div>
                <div class="lg:col-span-7 lg:text-right">
                    <h2 class="font-serif text-3xl md:text-4xl font-bold text-[#901820]">
                        Beyond the classroom: <em class="italic text-[#E88820] font-semibold">testimonials that inspire.</em>
                    </h2>
                </div>
            </div>

            @php
                $videoTestimonials = [
                    [
                        'id' => $gs('video_1_id', 'CFyqVwEOxjA'),
                        'badge' => $gs('video_1_badge', 'Parent & Student Story'),
                        'title' => $gs('video_1_title', "From Velammal to IIT Kharagpur | Rithikesh's Journey"),
                    ],
                    [
                        'id' => $gs('video_2_id', 'oB8UB0WguN0'),
                        'badge' => $gs('video_2_badge', 'JEE Success Story'),
                        'title' => $gs('video_2_title', "From 9th Grade to IIT Madras | Lakshana's Journey"),
                    ],
                    [
                        'id' => $gs('video_3_id', 'HZWkZtQ0qjg'),
                        'badge' => $gs('video_3_badge', 'NEET Success Story'),
                        'title' => $gs('video_3_title', "From Nagapattinam to NEET Rank 550 | Nilavarasi's Journey"),
                    ],
                ];
            @endphp

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($videoTestimonials as $index => $video)
                    <div class="reveal reveal-delay-{{ $index + 1 }} rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                        <div class="aspect-video w-full bg-black">
                            <iframe
                                src="https://www.youtube.com/embed/{{ $video['id'] }}"
                                title="{{ $video['title'] }}"
                                class="w-full h-full"
                                loading="lazy"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen></iframe>
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between bg-white border-t border-[#F3E8E2]">
                            <div>
                                <span class="inline-block text-[10px] font-semibold uppercase tracking-widest text-[#E88820] mb-1.5">{{ $video['badge'] }}</span>
                                <h3 class="font-serif text-lg font-bold text-[#901820] leading-snug">{{ $video['title'] }}</h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Latest Achievements & Student Stories --}}
    <section class="py-20 bg-[#FFF8F1]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12 reveal">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Student &amp; Alumni Stories</p>
                    <h2 class="font-serif text-3xl md:text-4xl font-bold text-[#901820]">Latest Achievements</h2>
                </div>
                <a href="{{ route('achievements') }}" class="text-xs font-semibold uppercase tracking-widest text-[#901820] hover:text-[#E88820] transition">
                    View All Achievements →
                </a>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse($achievements as $index => $achievement)
                    <article class="reveal reveal-delay-{{ ($index % 3) + 1 }} rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] overflow-hidden flex flex-col justify-between">
                        <div>
                            @if($achievement->featured_image_url)
                                <img src="{{ $achievement->featured_image_url }}" alt="{{ $achievement->title }}" class="h-44 w-full object-cover">
                            @endif
                            <div class="p-6">
                                <span class="inline-block text-[10px] font-semibold uppercase tracking-widest bg-[#901820] text-white px-2.5 py-1 rounded-sm mb-3">
                                    {{ $achievement->category }}
                                </span>
                                <h3 class="font-serif text-xl font-bold text-[#901820] mb-2">{{ $achievement->title }}</h3>
                                <p class="text-sm text-[#404040] leading-relaxed mb-4">{{ $achievement->summary }}</p>
                            </div>
                        </div>
                        <div class="px-6 pb-6">
                            <a href="{{ route('achievements.show', $achievement->slug) }}" class="text-xs font-semibold uppercase tracking-wider text-[#E88820] hover:text-[#901820]">
                                Read Story →
                            </a>
                        </div>
                    </article>
                @empty
                    @foreach([
                        ['cat' => 'Academics', 'title' => 'CBSE Board & Olympiad Toppers', 'desc' => 'Consistent 100% pass results with top state ranks in IOQM, SOF, and VISTO assessments.'],
                        ['cat' => 'Competitive', 'title' => 'IIT-JEE & NEET Foundation', 'desc' => 'Structured Daily Review and Test System (DRTS) empowering Grade VI–XII scholars.'],
                        ['cat' => 'Sports', 'title' => 'District & State Champions', 'desc' => 'Vellore campus athletes excelling in athletics, martial arts, and team sports.'],
                    ] as $index => $fallback)
                        <article class="reveal reveal-delay-{{ $index + 1 }} rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] p-6">
                            <span class="inline-block text-[10px] font-semibold uppercase tracking-widest bg-[#901820] text-white px-2.5 py-1 rounded-sm mb-3">{{ $fallback['cat'] }}</span>
                            <h3 class="font-serif text-xl font-bold text-[#901820] mb-2">{{ $fallback['title'] }}</h3>
                            <p class="text-sm text-[#404040] leading-relaxed">{{ $fallback['desc'] }}</p>
                        </article>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    {{-- 6. Admissions Open 2027-28 Banner --}}
    <section class="py-20 bg-[#901820] text-white text-center reveal">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-3">Admissions Open</p>
            <h2 class="font-serif text-3xl md:text-5xl font-bold mb-4">
                {{ $gs('cta_banner_heading', 'Admissions are now open for') }} <em class="italic text-[#E88820]">{{ $gs('cta_banner_year', '2027 – 28.') }}</em>
            </h2>
            <p class="text-sm md:text-base text-white/85 mb-8">
                {{ $gs('cta_banner_subtext', 'Pre-KG to Grade XII · CBSE · Residential & Day-Scholar Options at Vellore') }}
            </p>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <button type="button" onclick="openHomeAdmissionPopup()"
                   class="inline-flex items-center gap-2 rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-9 py-4 text-xs font-bold uppercase tracking-[0.2em] transition shadow-lg cursor-pointer">
                    Enquire Now →
                </button>
                <a href="{{ route('admissions') }}"
                   class="inline-flex items-center gap-2 rounded-sm border border-white/40 hover:border-white text-white px-8 py-4 text-xs font-bold uppercase tracking-[0.2em] transition">
                    View Admissions Process
                </a>
            </div>
        </div>
    </section>

    {{-- Index Page Pop-up Admission Form Modal --}}
    <div id="home-admission-popup"
         class="hidden fixed inset-0 z-[60] bg-black/65 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto transition-opacity duration-300"
         role="dialog" aria-modal="true" aria-labelledby="home-popup-title">
        <div class="relative w-full max-w-4xl max-h-[92vh] overflow-y-auto rounded-sm shadow-2xl grid md:grid-cols-12 bg-white my-auto">
            <button type="button" onclick="closeHomeAdmissionPopup()"
                    class="absolute top-3 right-3 w-9 h-9 rounded-full bg-[#901820] hover:bg-[#6E1118] text-white font-bold shadow-md flex items-center justify-center cursor-pointer z-20 transition"
                    aria-label="Close Admission Form">
                &times;
            </button>

            {{-- Left Maroon Highlight Panel --}}
            <div class="md:col-span-5 bg-gradient-to-br from-[#901820] to-[#6E1118] text-white p-7 md:p-8 flex flex-col justify-between relative overflow-hidden">
                <div class="absolute -bottom-16 -right-16 w-48 h-48 rounded-full bg-[#E88820]/20 blur-2xl pointer-events-none"></div>
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">
                        Velammal Bodhi Campus – Vellore
                    </p>
                    <h3 id="home-popup-title" class="font-serif text-3xl font-bold leading-tight mb-3">
                        Admissions Open <span class="text-[#E88820] italic">2027 – 28</span>
                    </h3>
                    <p class="text-sm text-white/85 leading-relaxed mb-6">
                        Pre-KG to Grade XII · CBSE · Integrated IIT-JEE, NEET &amp; Olympiad Foundation. Limited seats available — enquire today.
                    </p>
                    <ul class="space-y-2.5 text-xs text-white/90">
                        <li class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#E88820]"></span>
                            78 Classrooms &amp; 6 Modern Laboratories
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#E88820]"></span>
                            Residential &amp; Day-Scholar Options
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#E88820]"></span>
                            Dedicated Vellore Admissions Counselling
                        </li>
                    </ul>
                </div>
                <div class="mt-8 pt-4 border-t border-white/15 text-xs text-white/75">
                    Need immediate help? Call <strong class="text-white">{{ config('campus.phones')[0] }}</strong>
                </div>
            </div>

            {{-- Right Zoho Webform Panel --}}
            <div class="md:col-span-7 bg-[#FFF8F1] p-6 md:p-8">
                <x-zoho-webform
                    heading="Quick Admission Enquiry"
                    subheading="Submit your details and our Vellore admissions team will call you back."
                    submitLabel="Apply for Admission Now →"
                    :compact="true"
                    class="border-0 shadow-none bg-transparent p-0" />
            </div>
        </div>
    </div>

    @if(isset($activePopup) && $activePopup)
        {{-- Active Admin Event Pop-up (One Pop-up at a Time) --}}
        <div id="event-image-popup"
             class="hidden fixed inset-0 z-[65] bg-black/70 backdrop-blur-sm flex items-center justify-center p-4"
             role="dialog" aria-modal="true" aria-label="{{ $activePopup->title }}">
            <div class="relative max-w-2xl w-full bg-white rounded-sm overflow-hidden shadow-2xl">
                <button type="button" onclick="closeEventImagePopup()"
                        class="absolute top-3 right-3 w-9 h-9 rounded-full bg-[#901820] hover:bg-[#6E1118] text-white font-bold shadow-md flex items-center justify-center cursor-pointer z-10"
                        aria-label="Close Event Pop-up">
                    &times;
                </button>
                @if($activePopup->link_url)
                    <a href="{{ $activePopup->link_url }}" target="_blank" rel="noopener" class="block">
                        <img src="{{ asset($activePopup->image_path) }}" alt="{{ $activePopup->title }}" class="w-full max-h-[82vh] object-contain bg-[#FFF8F1]">
                    </a>
                @else
                    <img src="{{ asset($activePopup->image_path) }}" alt="{{ $activePopup->title }}" class="w-full max-h-[82vh] object-contain bg-[#FFF8F1]">
                @endif
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    function openEventImagePopup() {
        const modal = document.getElementById('event-image-popup');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    }

    function closeEventImagePopup() {
        const modal = document.getElementById('event-image-popup');
        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }

    function openHomeAdmissionPopup() {
        const modal = document.getElementById('home-admission-popup');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    }

    function closeHomeAdmissionPopup() {
        const modal = document.getElementById('home-admission-popup');
        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('home-admission-popup');
        if (!modal) return;

        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeHomeAdmissionPopup();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeHomeAdmissionPopup();
            }
        });

        const eventPopup = document.getElementById('event-image-popup');
        if (eventPopup) {
            eventPopup.addEventListener('click', function (e) {
                if (e.target === eventPopup) closeEventImagePopup();
            });
            setTimeout(openEventImagePopup, 1500);
        } else {
            setTimeout(openHomeAdmissionPopup, 1500);
        }

        // Number count-up animation on scroll
        const counters = document.querySelectorAll('[data-count-up]');
        if (counters.length) {
            const animateCounter = function (el) {
                if (el.dataset.counted === '1') return;
                el.dataset.counted = '1';
                const target = parseInt(el.dataset.countTarget || '0', 10);
                const suffix = el.dataset.countSuffix || '';
                const duration = 1400;
                const start = performance.now();

                function tick(now) {
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const current = Math.round(eased * target);
                    el.textContent = current + suffix;
                    if (progress < 1) {
                        requestAnimationFrame(tick);
                    } else {
                        el.textContent = target + suffix;
                    }
                }
                requestAnimationFrame(tick);
            };

            if ('IntersectionObserver' in window) {
                const countObserver = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            animateCounter(entry.target);
                            countObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.35 });
                counters.forEach(function (el) { countObserver.observe(el); });
            } else {
                counters.forEach(animateCounter);
            }
        }

        // Achiever Banner Carousel (auto-scroll + touch swipe)
        const track = document.getElementById('achiever-track');
        const carousel = document.getElementById('achiever-carousel');
        const counterEl = document.getElementById('achiever-counter');
        const dots = document.querySelectorAll('[data-achiever-dot]');
        const totalSlides = parseInt(carousel?.dataset.totalSlides || '3', 10);
        let currentSlide = 0;
        let autoTimer = null;

        function renderSlide() {
            if (!track) return;
            track.style.transform = 'translateX(-' + (currentSlide * 100) + '%)';
            if (counterEl) {
                counterEl.textContent = String(currentSlide + 1).padStart(2, '0') + ' / ' + String(totalSlides).padStart(2, '0');
            }
            dots.forEach(function (dot, idx) {
                if (idx === currentSlide) {
                    dot.classList.remove('w-2', 'bg-[#901820]/30');
                    dot.classList.add('w-6', 'bg-[#901820]');
                } else {
                    dot.classList.remove('w-6', 'bg-[#901820]');
                    dot.classList.add('w-2', 'bg-[#901820]/30');
                }
            });
        }

        window.goToAchieverSlide = function (index) {
            currentSlide = (index + totalSlides) % totalSlides;
            renderSlide();
        };

        window.moveAchieverSlide = function (delta) {
            window.goToAchieverSlide(currentSlide + delta);
        };

        function startAutoSlide() {
            stopAutoSlide();
            autoTimer = setInterval(function () {
                window.moveAchieverSlide(1);
            }, 4500);
        }

        function stopAutoSlide() {
            if (autoTimer) {
                clearInterval(autoTimer);
                autoTimer = null;
            }
        }

        if (carousel) {
            startAutoSlide();
            carousel.addEventListener('mouseenter', stopAutoSlide);
            carousel.addEventListener('mouseleave', startAutoSlide);

            let touchStartX = 0;
            carousel.addEventListener('touchstart', function (e) {
                touchStartX = e.changedTouches[0].screenX;
                stopAutoSlide();
            }, { passive: true });
            carousel.addEventListener('touchend', function (e) {
                const diff = e.changedTouches[0].screenX - touchStartX;
                if (Math.abs(diff) > 40) {
                    window.moveAchieverSlide(diff < 0 ? 1 : -1);
                }
                startAutoSlide();
            }, { passive: true });
        }
    });
</script>
@endpush
