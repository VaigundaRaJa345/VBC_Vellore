@extends('layouts.app')

@section('content')
<section class="bg-[#FFF8F1] py-16 border-b border-[#F3E8E2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Contact Us</p>
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-[#901820] mb-4">Begin a Conversation with Bodhi Vellore</h1>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-12">
        <div class="lg:col-span-5 space-y-6">
            <div class="rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] p-7 space-y-4 text-sm text-[#404040]">
                <h2 class="font-serif text-2xl font-bold text-[#901820]">{{ config('campus.name') }}</h2>
                <p><strong>Address:</strong><br>{{ config('campus.address') }}</p>
                <p><strong>Phone:</strong><br>{{ implode(' / ', config('campus.phones')) }}</p>
                <p><strong>Email:</strong><br>{{ config('campus.email') }}</p>
                <p><strong>Office Hours:</strong><br>{{ \App\Models\SiteSetting::getValue('contact_hours', 'Monday – Saturday, 8:30 AM – 4:30 PM') }}</p>
                <a href="{{ config('campus.google_maps_url') }}" target="_blank" rel="noopener"
                   class="inline-block text-xs font-semibold uppercase tracking-wider text-[#E88820] hover:text-[#901820]">
                    Open in Google Maps →
                </a>
            </div>
        </div>
        <div class="lg:col-span-7">
            <x-zoho-webform heading="Request a Callback" />
        </div>
    </div>
</section>
@endsection
