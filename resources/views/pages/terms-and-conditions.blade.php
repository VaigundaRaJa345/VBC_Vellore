@extends('layouts.app')

@section('content')
@php
    $campusName = \App\Models\SiteSetting::getValue('campus_name', config('campus.name'));
    $campusEmail = \App\Models\SiteSetting::getValue('footer_email', config('campus.email'));
@endphp

<section class="bg-[#FFF8F1] py-16 border-b border-[#F3E8E2]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Legal</p>
        <h1 class="font-serif text-4xl font-bold text-[#901820] mb-3">Terms &amp; Conditions</h1>
        <p class="text-sm text-[#404040]">Effective Date: {{ date('F Y') }} · {{ $campusName }}</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-8 text-sm text-[#333333] leading-relaxed">
        <div>
            <h2 class="font-serif text-2xl font-bold text-[#901820] mb-2">1. Acceptance of Terms</h2>
            <p>
                By accessing or submitting information on {{ $campusName }}'s website, you agree to be bound by these Terms &amp; Conditions and our <a href="{{ route('privacy-policy') }}" class="text-[#901820] underline font-semibold">Privacy Policy</a>.
            </p>
        </div>

        <div>
            <h2 class="font-serif text-2xl font-bold text-[#901820] mb-2">2. Admissions Enquiries &amp; Applications</h2>
            <p>
                Submitting an online admissions enquiry or application form does not automatically guarantee admission. Final admission is subject to seat availability, interaction/assessment, document verification, and compliance with CBSE and school admission norms.
            </p>
        </div>

        <div>
            <h2 class="font-serif text-2xl font-bold text-[#901820] mb-2">3. Intellectual Property</h2>
            <p>
                All logos, text, photographs, videos, academic materials, and branding displayed on this website are the property of Velammal Bodhi Campus / Velammal Educational Trust and may not be reproduced or redistributed without prior written permission.
            </p>
        </div>

        <div>
            <h2 class="font-serif text-2xl font-bold text-[#901820] mb-2">4. Accuracy of Information &amp; External Links</h2>
            <p>
                While we strive to keep academic calendars, CBSE mandatory disclosures, and campus updates accurate and current, {{ $campusName }} reserves the right to update programmes, policies, or schedules without prior notice. External links (social media, maps, or partner portals) are governed by their respective terms.
            </p>
        </div>

        <div>
            <h2 class="font-serif text-2xl font-bold text-[#901820] mb-2">5. Contact &amp; Governing Law</h2>
            <p>
                These terms are governed by the laws of India. For any questions regarding these Terms &amp; Conditions, please contact us at <a href="mailto:{{ $campusEmail }}" class="text-[#901820] font-semibold underline">{{ $campusEmail }}</a>.
            </p>
        </div>
    </div>
</section>
@endsection
