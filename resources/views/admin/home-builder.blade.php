@extends('admin.layout')

@section('content')
<h1 class="text-2xl font-bold text-[#901820] mb-1">Home Page &amp; Campus Branding Builder</h1>
<p class="text-sm text-[#404040] mb-8">Customize banners, hero text, stats, YouTube testimonials, ticker, and campus branding for <strong>{{ $campus?->name }}</strong> without coding.</p>

{{-- 1. Top Home Page Banner Carousel --}}
<div class="bg-white rounded-sm border border-[#F3E8E2] p-6 mb-8 shadow-sm">
    <h2 class="text-lg font-bold text-[#901820] mb-1">1. Home Page Top Banner Carousel</h2>
    <p class="text-xs text-[#404040] mb-4">Upload banner slides shown at the very top of the home page. (If empty, the default 3 achiever banners are displayed.)</p>

    <form action="{{ route('admin.home-builder.banners.store') }}" method="POST" enctype="multipart/form-data" class="grid sm:grid-cols-4 gap-3 mb-6 items-end">
        @csrf
        <div>
            <label class="block text-[11px] font-semibold uppercase mb-1">Banner Title</label>
            <input type="text" name="title" placeholder="e.g. NEET 2026 Toppers" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
        </div>
        <div>
            <label class="block text-[11px] font-semibold uppercase mb-1">Optional Click URL</label>
            <input type="url" name="link_url" placeholder="https://..." class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
        </div>
        <div>
            <label class="block text-[11px] font-semibold uppercase mb-1">Banner Image *</label>
            <input type="file" name="photo" accept="image/*" required class="w-full text-xs">
        </div>
        <button type="submit" class="rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-4 py-2.5 text-xs font-semibold uppercase tracking-wider cursor-pointer">
            Upload Banner
        </button>
    </form>

    @if($banners->isNotEmpty())
        <div class="grid sm:grid-cols-3 gap-4">
            @foreach($banners as $banner)
                <div class="border border-[#F3E8E2] rounded-sm overflow-hidden bg-[#FFF8F1]">
                    <img src="{{ asset($banner->image_path) }}" alt="{{ $banner->title }}" class="h-32 w-full object-contain bg-white">
                    <div class="p-3 flex items-center justify-between text-xs">
                        <span class="font-semibold text-[#901820] truncate">{{ $banner->title ?: 'Banner' }}</span>
                        <form action="{{ route('admin.home-builder.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-700 font-semibold hover:underline cursor-pointer">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- 2. All Home & Branding Settings --}}
<form action="{{ route('admin.home-builder.settings') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
    @csrf

    {{-- Campus Identity & Integrations --}}
    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-[#901820]">2. Campus Identity, Logo &amp; Integrations</h2>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase mb-1">Campus Full Name</label>
                <input type="text" name="campus_name" value="{{ $settings['campus_name'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase mb-1">Short Name</label>
                <input type="text" name="campus_short_name" value="{{ $settings['campus_short_name'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase mb-1">Upload New Logo</label>
                <input type="file" name="logo" accept="image/*" class="w-full text-xs">
            </div>
        </div>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase mb-1">WhatsApp Number (digits)</label>
                <input type="text" name="campus_whatsapp" value="{{ $settings['campus_whatsapp'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase mb-1">Zoho Preferred Campus Value</label>
                <input type="text" name="zoho_preferred_campus" value="{{ $settings['zoho_preferred_campus'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase mb-1">Google Maps URL</label>
                <input type="url" name="campus_maps_url" value="{{ $settings['campus_maps_url'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    {{-- Location-Based SEO --}}
    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-[#901820]">2b. Location-Based SEO (Google Search)</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase mb-1">Campus City / Locality</label>
                <input type="text" name="seo_city" value="{{ $settings['seo_city'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase mb-1">State</label>
                <input type="text" name="seo_state" value="{{ $settings['seo_state'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase mb-1">SEO Meta Title</label>
            <input type="text" name="seo_title" value="{{ $settings['seo_title'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase mb-1">SEO Meta Description</label>
            <textarea name="seo_description" rows="2" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">{{ $settings['seo_description'] }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase mb-1">SEO Keywords (comma separated)</label>
            <input type="text" name="seo_keywords" value="{{ $settings['seo_keywords'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
        </div>
    </div>

    {{-- Announcement Ticker --}}
    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm space-y-3">
        <h2 class="text-lg font-bold text-[#901820]">3. Top Announcement Ticker</h2>
        <div class="grid md:grid-cols-3 gap-3">
            <input type="text" name="ticker_1" value="{{ $settings['ticker_1'] }}" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
            <input type="text" name="ticker_2" value="{{ $settings['ticker_2'] }}" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
            <input type="text" name="ticker_3" value="{{ $settings['ticker_3'] }}" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
        </div>
    </div>

    {{-- Hero Section --}}
    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-[#901820]">4. Hero Section</h2>
        <div>
            <label class="block text-xs font-semibold uppercase mb-1">Eyebrow Text</label>
            <input type="text" name="hero_eyebrow" value="{{ $settings['hero_eyebrow'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase mb-1">Headline (Line 1)</label>
                <input type="text" name="hero_title" value="{{ $settings['hero_title'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase mb-1">Headline Italic Gold Accent</label>
                <input type="text" name="hero_title_italic" value="{{ $settings['hero_title_italic'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase mb-1">Hero Description</label>
            <textarea name="hero_subtitle" rows="2" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">{{ $settings['hero_subtitle'] }}</textarea>
        </div>
    </div>

    {{-- Stats Counters --}}
    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-[#901820]">5. Animated Campus Stats Strip</h2>
        <div class="grid sm:grid-cols-4 gap-4">
            @for($i = 1; $i <= 4; $i++)
                <div class="space-y-2 bg-[#FFF8F1] p-3 rounded-sm border border-[#F3E8E2]">
                    <input type="text" name="stat_{{ $i }}_value" value="{{ $settings["stat_{$i}_value"] }}" placeholder="Value (e.g. 78)" class="w-full rounded-sm border border-[#F3E8E2] bg-white px-2.5 py-1.5 text-sm font-bold text-[#901820]">
                    <input type="text" name="stat_{{ $i }}_label" value="{{ $settings["stat_{$i}_label"] }}" placeholder="Label" class="w-full rounded-sm border border-[#F3E8E2] bg-white px-2.5 py-1.5 text-xs">
                </div>
            @endfor
        </div>
    </div>

    {{-- YouTube Video Testimonials --}}
    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-[#901820]">6. YouTube Video Testimonials (Paste YouTube URL or Video ID)</h2>
        <div class="grid md:grid-cols-3 gap-4">
            @for($i = 1; $i <= 3; $i++)
                <div class="space-y-2 bg-[#FFF8F1] p-3 rounded-sm border border-[#F3E8E2]">
                    <input type="text" name="video_{{ $i }}_id" value="{{ $settings["video_{$i}_id"] }}" placeholder="YouTube URL or ID" class="w-full rounded-sm border border-[#F3E8E2] bg-white px-2.5 py-1.5 text-xs">
                    <input type="text" name="video_{{ $i }}_badge" value="{{ $settings["video_{$i}_badge"] }}" placeholder="Badge" class="w-full rounded-sm border border-[#F3E8E2] bg-white px-2.5 py-1.5 text-xs">
                    <input type="text" name="video_{{ $i }}_title" value="{{ $settings["video_{$i}_title"] }}" placeholder="Title" class="w-full rounded-sm border border-[#F3E8E2] bg-white px-2.5 py-1.5 text-xs">
                </div>
            @endfor
        </div>
    </div>

    {{-- Admissions CTA Banner --}}
    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-[#901820]">7. Admissions CTA Banner</h2>
        <div class="grid sm:grid-cols-3 gap-4">
            <input type="text" name="cta_banner_heading" value="{{ $settings['cta_banner_heading'] }}" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            <input type="text" name="cta_banner_year" value="{{ $settings['cta_banner_year'] }}" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            <input type="text" name="cta_banner_subtext" value="{{ $settings['cta_banner_subtext'] }}" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
        </div>
    </div>

    <button type="submit" class="rounded-sm bg-[#901820] hover:bg-[#6E1118] text-white px-8 py-3.5 text-xs font-semibold uppercase tracking-widest cursor-pointer shadow-md">
        Save All Home &amp; Branding Changes
    </button>
</form>
@endsection
