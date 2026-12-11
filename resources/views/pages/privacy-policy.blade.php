@extends('layouts.app')

@section('content')
@php
    $campusName = \App\Models\SiteSetting::getValue('campus_name', config('campus.name'));
    $campusEmail = \App\Models\SiteSetting::getValue('footer_email', config('campus.email'));
    $campusPhones = \App\Models\SiteSetting::getValue('footer_phones', implode(' / ', config('campus.phones')));
    $campusAddress = \App\Models\SiteSetting::getValue('footer_address', config('campus.address'));
@endphp

<section class="bg-[#FFF8F1] py-16 border-b border-[#F3E8E2]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Legal &amp; Data Protection</p>
        <h1 class="font-serif text-4xl font-bold text-[#901820] mb-3">Privacy Policy</h1>
        <p class="text-sm text-[#404040]">Effective Date: {{ date('F Y') }} · {{ $campusName }}</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-8 text-sm text-[#333333] leading-relaxed">
        <div>
            <h2 class="font-serif text-2xl font-bold text-[#901820] mb-2">1. Information We Collect</h2>
            <p>
                When you submit an admissions enquiry, callback request, or newsletter subscription on {{ $campusName }}'s website, we may collect your name, student name, grade applying for, parent/guardian name, phone number, email address, and campaign/referral parameters (such as UTM tags). We also record basic technical visit metadata (page path and approximate city/country) to improve campus website performance.
            </p>
        </div>

        <div>
            <h2 class="font-serif text-2xl font-bold text-[#901820] mb-2">2. How We Use Your Information</h2>
            <ul class="list-disc list-inside space-y-1.5 text-[#404040]">
                <li>To respond to admissions enquiries and schedule campus visits or counselling calls.</li>
                <li>To route your enquiry securely to our Velammal Admissions &amp; Telecalling team via Zoho CRM.</li>
                <li>To send campus updates, event invitations, and promotional announcements when you subscribe to our newsletter (with an option to opt out anytime).</li>
                <li>To maintain campus website security and understand visitor interest across programmes.</li>
            </ul>
        </div>

        <div>
            <h2 class="font-serif text-2xl font-bold text-[#901820] mb-2">3. Data Sharing &amp; Third-Party Services</h2>
            <p>
                We do not sell or rent parent or student contact details to third parties. Submitted enquiry and subscription details are stored securely in our school management systems and Zoho CRM solely for admissions and official campus communication. Embedded third-party content (such as YouTube videos or Google Maps) is subject to those providers' respective privacy policies.
            </p>
        </div>

        <div>
            <h2 class="font-serif text-2xl font-bold text-[#901820] mb-2">4. Your Rights &amp; Opt-Out</h2>
            <p>
                You may request access to, correction of, or deletion of your contact information, or unsubscribe from promotional emails at any time by contacting our campus office:
            </p>
            <div class="mt-3 p-4 rounded-sm bg-[#FFF8F1] border border-[#F3E8E2] text-xs space-y-1">
                <p><strong>{{ $campusName }}</strong></p>
                <p>{{ $campusAddress }}</p>
                <p>Email: <a href="mailto:{{ $campusEmail }}" class="text-[#901820] font-semibold underline">{{ $campusEmail }}</a> · Phone: {{ $campusPhones }}</p>
            </div>
        </div>
    </div>
</section>
@endsection
