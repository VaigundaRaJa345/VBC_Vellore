@extends('layouts.app')

@section('content')
<section class="bg-[#FFF8F1] py-16 border-b border-[#F3E8E2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @if($submitted)
            <div class="mb-8 rounded-sm bg-green-50 border border-green-300 text-green-900 px-6 py-4 text-sm font-medium">
                Thank you! Your admissions enquiry for {{ config('campus.name') }} has been received. Our team will contact you shortly.
            </div>
        @endif
        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Admissions 2027–28</p>
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-[#901820] mb-4">{{ \App\Models\SiteSetting::getValue('admissions_title', 'A Place Where Potential Meets Purpose') }}</h1>
        <p class="text-base text-[#404040] max-w-3xl">
            {{ \App\Models\SiteSetting::getValue('admissions_intro', 'Applications are open for Pre-KG through Grade XII at ' . config('campus.name') . '.') }}
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-12">
        <div class="lg:col-span-6 space-y-8">
            <div>
                <h2 class="font-serif text-2xl font-bold text-[#901820] mb-4">4-Step Admissions Process</h2>
                <ol class="space-y-3 text-sm text-[#404040] list-decimal list-inside">
                    <li>Submit the online Admissions Enquiry form.</li>
                    <li>Schedule a campus visit &amp; interaction with our Vellore Admissions Counsellor.</li>
                    <li>Complete student assessment &amp; document verification.</li>
                    <li>Confirm seat allotment &amp; fee remittance.</li>
                </ol>
            </div>
            <div>
                <h2 class="font-serif text-2xl font-bold text-[#901820] mb-4">Documents Required</h2>
                <ul class="space-y-2 text-sm text-[#404040] list-disc list-inside">
                    <li>Birth Certificate</li>
                    <li>Previous Academic Report Card</li>
                    <li>Transfer Certificate (TC)</li>
                    <li>Aadhaar Card Copies (Student &amp; Parents)</li>
                    <li>Passport-size Photographs</li>
                </ul>
            </div>
        </div>
        <div class="lg:col-span-6">
            <x-zoho-webform heading="Apply for Admissions 2027–28" />
        </div>
    </div>
</section>
@endsection
