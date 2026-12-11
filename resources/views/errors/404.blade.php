@extends('layouts.app')

@section('content')
@php
    $campusName = \App\Models\SiteSetting::getValue('campus_name', config('campus.name'));
@endphp

<section class="bg-[#FFF8F1] py-20 md:py-28 border-b border-[#F3E8E2]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center">
        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-3">{{ $campusName }}</p>
        <div class="font-serif text-7xl sm:text-8xl font-bold text-[#901820] leading-none mb-4">404</div>
        <h1 class="font-serif text-3xl md:text-4xl font-bold text-[#901820] mb-4">
            Page Not <em class="italic text-[#E88820] font-semibold">Found.</em>
        </h1>
        <p class="text-sm md:text-base text-[#404040] leading-relaxed max-w-xl mx-auto mb-8">
            The page you are looking for may have been moved, renamed, or is temporarily unavailable. Use the links below to explore our campus.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4 mb-10">
            <a href="{{ route('home') }}"
               class="rounded-sm bg-[#901820] hover:bg-[#6E1118] text-white px-7 py-3.5 text-xs font-semibold uppercase tracking-[0.18em] transition shadow-md">
                Back to Home →
            </a>
            <a href="{{ route('enquire') }}"
               class="rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-7 py-3.5 text-xs font-semibold uppercase tracking-[0.18em] transition shadow-md">
                Admissions Enquiry
            </a>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-5 text-xs font-semibold uppercase tracking-wider text-[#901820]">
            <a href="{{ route('academics') }}" class="hover:text-[#E88820] transition">Academics</a>
            <span class="text-[#F3E8E2]">|</span>
            <a href="{{ route('blog') }}" class="hover:text-[#E88820] transition">Weekly Blog</a>
            <span class="text-[#F3E8E2]">|</span>
            <a href="{{ route('disclosure') }}" class="hover:text-[#E88820] transition">Mandatory Disclosure</a>
            <span class="text-[#F3E8E2]">|</span>
            <a href="{{ route('contact') }}" class="hover:text-[#E88820] transition">Contact Us</a>
        </div>
    </div>
</section>
@endsection
