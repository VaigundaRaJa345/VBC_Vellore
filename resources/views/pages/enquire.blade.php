@extends('layouts.app')

@section('content')
<section class="py-16 bg-[#FFF8F1]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-8">
            <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Admissions 2027–28</p>
            <h1 class="font-serif text-4xl font-bold text-[#901820] mb-2">Begin Your Child's Bodhi Journey</h1>
            <p class="text-sm text-[#404040]">{{ config('campus.name') }} · {{ config('campus.address') }}</p>
        </div>
        <x-zoho-webform heading="Admissions Enquiry Form" />
    </div>
</section>
@endsection
