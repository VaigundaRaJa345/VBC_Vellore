@extends('layouts.app')

@section('content')
<section class="bg-[#FFF8F1] py-16 border-b border-[#F3E8E2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Academics</p>
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-[#901820] mb-4">{{ \App\Models\SiteSetting::getValue('academics_title', 'A Curriculum Built on Rigor & Wonder') }}</h1>
        <p class="text-base text-[#404040] max-w-3xl leading-relaxed">
            {{ \App\Models\SiteSetting::getValue('academics_intro', config('campus.name') . ' delivers the CBSE curriculum enhanced by our Daily Review and Test System (DRTS), VISTO competency assessments, and integrated competitive foundation.') }}
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-12">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] p-7">
                <h2 class="font-serif text-2xl font-bold text-[#901820] mb-3">DRTS &amp; VISTO</h2>
                <p class="text-sm text-[#404040] leading-relaxed">
                    <strong>DRTS (Daily Review and Test System)</strong> ensures daily concept mastery, while <strong>VISTO</strong> benchmarks science and mathematics competency annually.
                </p>
            </div>
            <div class="rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] p-7">
                <h2 class="font-serif text-2xl font-bold text-[#901820] mb-3">Foundation (Grade VI–X)</h2>
                <p class="text-sm text-[#404040] leading-relaxed">
                    Structured Olympiad &amp; competitive prep covering <strong>IOQM, RMO, AMTI, NSEJS, NSEP, NSEC, NSEB, IMO, SOF</strong> alongside early NEET &amp; JEE orientation.
                </p>
            </div>
            <div class="rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] p-7">
                <h2 class="font-serif text-2xl font-bold text-[#901820] mb-3">Senior Secondary (XI–XII)</h2>
                <p class="text-sm text-[#404040] leading-relaxed">
                    Focused streams with integrated coaching for <strong>NEET, JEE, CUET, CLAT, NIFT, NDA, NATA,</strong> and <strong>SAT</strong>.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
