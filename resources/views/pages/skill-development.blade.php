@extends('layouts.app')

@section('content')
{{-- 0. Hero Banner --}}
<section class="bg-gradient-to-br from-[#901820] to-[#6E1118] text-white py-16 md:py-20 border-b border-[#E88820]/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 reveal">
        <div class="flex items-center gap-3 mb-3">
            <span class="h-px w-10 bg-[#E88820]"></span>
            <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820]">High-focus programmes</p>
        </div>
        <h1 class="font-serif text-4xl md:text-5xl font-bold mb-4">{{ \App\Models\SiteSetting::getValue('skills_title', 'Skill Development') }}</h1>
        <p class="text-base md:text-lg text-white/85 max-w-3xl leading-relaxed">
            {{ \App\Models\SiteSetting::getValue('skills_intro', 'Creative, confident and prepared for the future — learning that goes far beyond academics at ' . config('campus.name') . '.') }}
        </p>
    </div>
</section>

{{-- Sub-navigation Anchor Bar --}}
<div class="bg-[#FFF8F1] border-b border-[#F3E8E2] sticky top-20 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center gap-6 overflow-x-auto py-3 text-xs font-semibold uppercase tracking-widest text-[#901820]">
        <a href="#high-focus" class="whitespace-nowrap hover:text-[#E88820] transition">High-focus programmes</a>
        <span class="text-[#F3E8E2]">|</span>
        <a href="#career-clubs" class="whitespace-nowrap hover:text-[#E88820] transition">Career clubs</a>
        <span class="text-[#F3E8E2]">|</span>
        <a href="#enrichment" class="whitespace-nowrap hover:text-[#E88820] transition">Beyond books</a>
        <span class="text-[#F3E8E2]">|</span>
        <a href="#sports" class="whitespace-nowrap hover:text-[#E88820] transition">Sports &amp; ECA</a>
    </div>
</div>

{{-- 1. Philosophy / Pillars --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="max-w-3xl mb-12 reveal">
            <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Future-ready learners</p>
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-[#901820] mb-3">Discover interests. Develop capabilities.</h2>
            <p class="text-sm md:text-base text-[#404040] leading-relaxed">
                A holistic approach to education nurtures not only academic proficiency, but also imagination, confidence and the ability to turn ideas into action.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach([
                ['title' => 'Think & create', 'desc' => 'Explore real problems, question assumptions, generate ideas and test practical solutions.'],
                ['title' => 'Connect & collaborate', 'desc' => 'Build empathy, communicate clearly, work in teams and learn from constructive feedback.'],
                ['title' => 'Explore & aspire', 'desc' => 'Discover strengths through hands-on experiences and connect interests with future career pathways.'],
            ] as $index => $pillar)
                <div class="reveal reveal-delay-{{ $index + 1 }} rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] p-7">
                    <div class="w-10 h-10 rounded-full bg-[#901820]/10 text-[#901820] flex items-center justify-center font-serif font-bold mb-4">
                        0{{ $index + 1 }}
                    </div>
                    <h3 class="font-serif text-xl font-bold text-[#901820] mb-2">{{ $pillar['title'] }}</h3>
                    <p class="text-sm text-[#404040] leading-relaxed">{{ $pillar['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 2. High-Focus Programmes (Partner Logos) --}}
<section id="high-focus" class="py-20 bg-[#901820] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="mb-12 reveal">
            <div class="flex items-center gap-3 mb-2">
                <span class="h-px w-10 bg-[#E88820]"></span>
                <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820]">Our high-focus programmes</p>
            </div>
            <h2 class="font-serif text-3xl md:text-4xl font-bold">Many talents. Meaningful opportunities.</h2>
        </div>

        @php
            $programmes = [
                [
                    'logo' => 'Vadiva Logo.jpg',
                    'title' => 'Vadiva Creative Labs',
                    'desc' => 'Inspire. Innovate. Impact.',
                ],
                [
                    'logo' => 'Chitravathi.jpg',
                    'title' => 'Chitravathi Centre for Creativity',
                    'desc' => 'Art as a way of thinking, learning and becoming human.',
                ],
                [
                    'logo' => 'Penkraft.jpg',
                    'title' => 'Penkraft',
                    'desc' => 'The Velammal Academy of Calligraphy.',
                ],
                [
                    'logo' => 'Velammal Techsavvy.jpg',
                    'title' => 'TechSavvy Programme',
                    'desc' => 'Future-ready digital creators.',
                ],
                [
                    'logo' => 'Protox.jpg',
                    'title' => 'Protox / Protalks',
                    'desc' => 'Debate, diplomacy & Model United Nations.',
                ],
                [
                    'logo' => 'Cadence.jpg',
                    'title' => 'The Cadence School of Music',
                    'desc' => 'Learn music. Build confidence. Shape your future.',
                ],
                [
                    'logo' => 'Sports Academy.jpg',
                    'title' => 'Sports & The Velammal Sports Academy',
                    'desc' => 'Fitness. Sportsmanship. Teamwork.',
                ],
            ];
        @endphp

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($programmes as $index => $prog)
                <div class="reveal reveal-delay-{{ ($index % 3) + 1 }} rounded-sm bg-[#6E1118]/70 border border-white/15 p-6 flex flex-col hover:border-[#E88820] transition">
                    <div class="h-28 rounded-sm bg-white p-4 flex items-center justify-center mb-5 overflow-hidden">
                        <img src="{{ asset('images/' . rawurlencode($prog['logo'])) }}"
                             alt="{{ $prog['title'] }} logo"
                             class="max-h-20 w-auto object-contain">
                    </div>
                    <h3 class="font-serif text-xl font-bold text-white mb-2">{{ $prog['title'] }}</h3>
                    <p class="text-sm text-white/80 leading-relaxed">{{ $prog['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. Career Clubs --}}
<section id="career-clubs" class="py-20 bg-[#FFF8F1]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="max-w-3xl mb-12 reveal">
            <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Career clubs</p>
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-[#901820] mb-3">Eight domains. A world of possibilities.</h2>
            <p class="text-sm md:text-base text-[#404040] leading-relaxed">
                Career-focused clubs connect students with professional fields through projects, investigations, discussions and real-world applications.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach([
                ['code' => 'AKASH', 'desc' => 'Aviation, Aerospace & Space Sciences'],
                ['code' => 'YANTRA', 'desc' => 'Emerging Technologies & Digital Innovation'],
                ['code' => 'ILSA', 'desc' => 'Biological & Life Sciences'],
                ['code' => 'VRIKSHA', 'desc' => 'Agriculture & Environmental Sciences'],
                ['code' => 'VYAPAR', 'desc' => 'Business, Management & Entrepreneurship'],
                ['code' => 'VARNAM', 'desc' => 'Creative Arts, Media & Communication'],
                ['code' => 'PRAGYAN', 'desc' => 'Education, Humanities & Social Sciences'],
                ['code' => 'VIDHI', 'desc' => 'Law, Forensics & Justice Sciences'],
            ] as $index => $club)
                <div class="reveal reveal-delay-{{ ($index % 3) + 1 }} rounded-sm bg-white border border-[#F3E8E2] border-t-4 border-t-[#E88820] p-6 shadow-sm">
                    <h3 class="font-serif text-xl font-bold text-[#901820] mb-2">{{ $club['code'] }}</h3>
                    <p class="text-sm text-[#404040]">{{ $club['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. Beyond Books (Enrichment Clubs) --}}
<section id="enrichment" class="py-16 bg-white border-y border-[#F3E8E2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center reveal">
        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Beyond books</p>
        <h2 class="font-serif text-3xl md:text-4xl font-bold text-[#901820] mb-3">Clubs that expand horizons.</h2>
        <p class="text-sm md:text-base text-[#404040] max-w-2xl mx-auto mb-8">
            Curiosity finds expression in reading, science, sustainability, culture and creative communication.
        </p>

        <div class="flex flex-wrap justify-center gap-3 max-w-4xl mx-auto">
            @foreach([
                'Design Thinking Club', 'MUN & Debate Club', 'Music Club', 'Quiz Club',
                'Astronomy Club', 'Ramanujam Club', 'Nature & SDG Club', 'Mass Media Club',
                'Heritage Club', 'Read to Lead Club', 'Vaayu Club', 'Entrepreneurship Club',
                'Puppetry Club', 'Coding Club',
            ] as $pill)
                <span class="px-4 py-2 rounded-full bg-[#FFF8F1] border border-[#F3E8E2] text-xs font-semibold text-[#901820]">
                    {{ $pill }}
                </span>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. Sports & ECA --}}
<section id="sports" class="py-20 bg-[#FFF8F1]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="mb-12 reveal">
            <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Active lives</p>
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-[#901820]">A structured pathway in sport.</h2>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mb-14">
            @foreach([
                ['title' => 'Grassroots development', 'desc' => 'After-school grassroots training identifies interests and develops sporting skills, alongside a structured physical education curriculum.'],
                ['title' => 'Personalised guidance', 'desc' => 'An annual Sports Battery Test considers height, weight, BMI and strength to guide individual development, with periodic expert-led camps.'],
                ['title' => 'Choice beyond sport', 'desc' => 'Optional activities include dance, vocal music, keyboard, guitar, drums, Silambam, Karate and Taekwondo.'],
                ['title' => 'The Velammal Sports Academy', 'desc' => 'For students serious about a sporting career — dedicated facilities and expert coaches help them excel academically and athletically.'],
            ] as $index => $pathway)
                <div class="reveal reveal-delay-{{ ($index % 2) + 1 }} bg-white border-l-4 border-[#E88820] p-6 rounded-sm shadow-sm">
                    <h3 class="font-serif text-xl font-bold text-[#901820] mb-2">{{ $pathway['title'] }}</h3>
                    <p class="text-sm text-[#404040] leading-relaxed">{{ $pathway['desc'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="rounded-sm bg-[#901820] text-white p-8 md:p-10 reveal">
            <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Beyond the classroom</p>
            <h3 class="font-serif text-2xl md:text-3xl font-bold mb-6">Activities for the overall development of every student.</h3>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['title' => 'Sports', 'desc' => 'Tennis, cricket, athletics, basketball, badminton and more, coached across our campus grounds.'],
                    ['title' => 'NCC', 'desc' => 'Discipline, service and leadership built through National Cadet Corps training.'],
                    ['title' => 'School band', 'desc' => 'Students perform together at assemblies, functions and school ceremonies.'],
                    ['title' => 'Clubs', 'desc' => 'Academic, creative and service clubs where students lead and collaborate.'],
                    ['title' => 'Competitions', 'desc' => 'Inter-house and inter-school contests that bring out the best in every learner.'],
                    ['title' => 'Martial Arts & Fitness', 'desc' => 'Structured training in Silambam, Karate, Taekwondo and physical conditioning.'],
                ] as $act)
                    <div class="border border-white/15 bg-[#6E1118]/60 rounded-sm p-5">
                        <h4 class="font-serif text-lg font-bold text-[#E88820] mb-1.5">{{ $act['title'] }}</h4>
                        <p class="text-sm text-white/80">{{ $act['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
