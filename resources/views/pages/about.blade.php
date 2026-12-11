@extends('layouts.app')

@section('content')
<section class="bg-[#FFF8F1] py-16 border-b border-[#F3E8E2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">About Us · Since 1986</p>
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-[#901820] mb-4">{{ \App\Models\SiteSetting::getValue('about_title', 'Enlightenment Through Education') }}</h1>
        <p class="text-base text-[#404040] max-w-3xl leading-relaxed">
            {{ \App\Models\SiteSetting::getValue('about_intro', config('campus.name') . ' carries forward the Velammal Educational Trust legacy of nearly four decades, uniting CBSE academic rigor with residential and day-scholar character formation in Vellore.') }}
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid md:grid-cols-2 gap-12 items-start">
        <div class="space-y-5">
            <h2 class="font-serif text-3xl font-bold text-[#901820]">Our Philosophy &amp; Legacy</h2>
            <p class="text-sm md:text-base text-[#404040] leading-relaxed">
                {{ \App\Models\SiteSetting::getValue('about_philosophy', "Founded in 1986, Velammal has grown into one of South India's most respected educational institutions. At Vellore, our Bodhi Campus provides a calm, structured sanctuary where students master foundational concepts and build lifelong discipline.") }}
            </p>
            <p class="text-sm md:text-base text-[#404040] leading-relaxed">
                With {{ implode(', ', config('campus.infrastructure')) }}, our campus supports both day scholars and residential students from Pre-KG through Grade XII.
            </p>
        </div>
        <div class="bg-[#FFF8F1] border border-[#F3E8E2] rounded-sm p-8">
            <h3 class="font-serif text-2xl font-bold text-[#901820] mb-4">Vellore Campus Snapshot</h3>
            <ul class="space-y-3 text-sm text-[#404040]">
                <li><strong class="text-[#901820]">Affiliation:</strong> {{ config('campus.affiliation') }}</li>
                <li><strong class="text-[#901820]">Address:</strong> {{ config('campus.address') }}</li>
                <li><strong class="text-[#901820]">Infrastructure:</strong> {{ implode(' · ', config('campus.infrastructure')) }}</li>
            </ul>
        </div>
    </div>
</section>
@endsection
