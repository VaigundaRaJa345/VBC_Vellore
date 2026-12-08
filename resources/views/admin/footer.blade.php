@extends('admin.layout')

@section('content')
<h1 class="text-2xl font-bold text-[#901820] mb-6">Footer Content</h1>

<div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm max-w-3xl">
    <form action="{{ route('admin.footer.update') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Mission / About Text *</label>
            <textarea name="footer_mission" rows="3" required class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">{{ old('footer_mission', $footer_mission) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Campus Address *</label>
            <input type="text" name="footer_address" value="{{ old('footer_address', $footer_address) }}" required class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Phone Numbers *</label>
                <input type="text" name="footer_phones" value="{{ old('footer_phones', $footer_phones) }}" required class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Email Address *</label>
                <input type="email" name="footer_email" value="{{ old('footer_email', $footer_email) }}" required class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
        </div>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Facebook URL</label>
                <input type="url" name="footer_facebook" value="{{ old('footer_facebook', $footer_facebook) }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Instagram URL</label>
                <input type="url" name="footer_instagram" value="{{ old('footer_instagram', $footer_instagram) }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">YouTube URL</label>
                <input type="url" name="footer_youtube" value="{{ old('footer_youtube', $footer_youtube) }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
        </div>
        <button type="submit" class="rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-6 py-2.5 text-xs font-semibold uppercase tracking-wider cursor-pointer">
            Save Footer Content
        </button>
    </form>
</div>
@endsection
