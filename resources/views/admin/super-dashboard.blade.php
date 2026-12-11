@extends('admin.layout')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-[#E88820] mb-1">Central Multi-Campus Control</p>
        <h1 class="text-3xl font-bold text-[#901820]">Super Admin Dashboard</h1>
        <p class="text-sm text-[#404040] mt-1">Select any Velammal Bodhi Campus below to manage its Achievements, Mandatory Disclosures, Gallery, Footer, and Pop-ups.</p>
    </div>
</div>

{{-- Network-Wide Analytics --}}
<div class="grid sm:grid-cols-3 gap-5 mb-8">
    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#E88820]">Network Live Users (5m)</p>
            <span class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse"></span>
        </div>
        <p class="text-3xl font-bold text-[#901820] mt-2">{{ $networkLiveUsers }}</p>
    </div>
    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#E88820]">Total Network Visits</p>
        <p class="text-3xl font-bold text-[#901820] mt-2">{{ number_format($networkVisits) }}</p>
    </div>
    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#E88820]">Total Network Enquiries</p>
        <p class="text-3xl font-bold text-[#901820] mt-2">{{ number_format($networkEnquiries) }}</p>
    </div>
</div>

{{-- Campus Grid --}}
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
    @foreach($campuses as $campus)
        @php $isSelected = (int) $selectedCampusId === (int) $campus->id; @endphp
        <div class="bg-white rounded-sm border {{ $isSelected ? 'border-[#E88820] ring-2 ring-[#E88820]/25' : 'border-[#F3E8E2]' }} p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-2 mb-3">
                    <h2 class="text-lg font-bold text-[#901820] leading-snug">{{ $campus->name }}</h2>
                    @if($isSelected)
                        <span class="shrink-0 px-2 py-0.5 rounded-full bg-[#E88820] text-white text-[10px] font-bold uppercase">Selected</span>
                    @endif
                </div>
                @if($campus->domain)
                    <p class="text-xs text-[#404040] mb-3">{{ $campus->domain }}</p>
                @endif

                <div class="grid grid-cols-3 gap-2 text-center bg-[#FFF8F1] rounded-sm p-3 mb-3 border border-[#F3E8E2]">
                    <div>
                        <p class="text-base font-bold text-[#901820]">{{ $campus->live_users }}</p>
                        <p class="text-[10px] uppercase tracking-wider text-[#404040]">Live</p>
                    </div>
                    <div>
                        <p class="text-base font-bold text-[#901820]">{{ $campus->visits_count }}</p>
                        <p class="text-[10px] uppercase tracking-wider text-[#404040]">Visits</p>
                    </div>
                    <div>
                        <p class="text-base font-bold text-[#901820]">{{ $campus->enquiries_count }}</p>
                        <p class="text-[10px] uppercase tracking-wider text-[#404040]">Enquiries</p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 text-center bg-white rounded-sm p-2 mb-4 border border-[#F3E8E2] text-xs">
                    <div><strong class="text-[#901820]">{{ $campus->achievements_count }}</strong> Achiev.</div>
                    <div><strong class="text-[#901820]">{{ $campus->disclosures_count }}</strong> Docs</div>
                    <div><strong class="text-[#901820]">{{ $campus->gallery_count }}</strong> Gallery</div>
                </div>
            </div>

            <form action="{{ route('admin.super.switch') }}" method="POST">
                @csrf
                <input type="hidden" name="campus_id" value="{{ $campus->id }}">
                <button type="submit"
                        class="w-full rounded-sm {{ $isSelected ? 'bg-[#901820] hover:bg-[#6E1118]' : 'bg-[#E88820] hover:bg-[#D17615]' }} text-white py-2.5 text-xs font-semibold uppercase tracking-wider cursor-pointer transition">
                    {{ $isSelected ? 'Open Campus Workspace →' : 'Manage This Campus →' }}
                </button>
            </form>
        </div>
    @endforeach
</div>

{{-- Top Network Locations --}}
<div class="bg-white rounded-sm border border-[#F3E8E2] overflow-hidden shadow-sm mb-10 max-w-3xl">
    <div class="bg-[#901820] text-white px-5 py-3 text-sm font-semibold">Visitor Locations Across Network</div>
    <div class="divide-y divide-[#F3E8E2] text-sm">
        @forelse($topLocations as $loc)
            <div class="px-5 py-3 flex items-center justify-between">
                <span class="font-medium text-[#333333]">{{ $loc->city ?: 'Unknown' }}, {{ $loc->country ?: 'Unknown' }}</span>
                <span class="font-bold text-[#901820]">{{ number_format($loc->visits) }} visits</span>
            </div>
        @empty
            <div class="px-5 py-4 text-xs text-[#404040]">No visitor location data recorded yet.</div>
        @endforelse
    </div>
</div>

{{-- Add New Campus --}}
<div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm max-w-3xl">
    <h2 class="text-xl font-bold text-[#901820] mb-4">Connect / Add New VBC Campus</h2>
    <form action="{{ route('admin.super.campuses.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Campus Name *</label>
                <input type="text" name="name" required placeholder="e.g. Velammal Bodhi Campus – Madurai" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Slug (optional)</label>
                <input type="text" name="slug" placeholder="e.g. madurai" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Website Domain</label>
                <input type="url" name="domain" placeholder="https://vbcmadurai.com" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Zoho CRM Picklist Value</label>
                <input type="text" name="preferred_campus_value" placeholder="e.g. VBC - Madurai" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
        </div>
        <button type="submit" class="rounded-sm bg-[#901820] hover:bg-[#6E1118] text-white px-6 py-2.5 text-xs font-semibold uppercase tracking-wider cursor-pointer">
            Add Campus &amp; Switch
        </button>
    </form>
</div>

{{-- Campus Admin Accounts --}}
<div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm max-w-4xl mt-8">
    <h2 class="text-xl font-bold text-[#901820] mb-1">Campus Website Admin Logins</h2>
    <p class="text-xs text-[#404040] mb-4">Create login credentials for each campus's Website Admin. They can only edit their assigned campus.</p>

    <form action="{{ route('admin.super.admins.store') }}" method="POST" class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3 mb-6">
        @csrf
        <input type="text" name="name" required placeholder="Admin Name" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
        <input type="email" name="email" required placeholder="campus@velammal.com" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
        <input type="password" name="password" required minlength="6" placeholder="Password (min 6)" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
        <select name="campus_id" required class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
            @foreach($campuses as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-4 py-2 text-xs font-semibold uppercase tracking-wider cursor-pointer">
            Create Admin
        </button>
    </form>

    <div class="divide-y divide-[#F3E8E2] border-t border-[#F3E8E2] text-xs">
        @foreach($campusAdmins as $adminUser)
            <div class="py-3 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <strong class="text-[#901820]">{{ $adminUser->name }}</strong>
                    <span class="text-[#404040] ml-2">{{ $adminUser->email }}</span>
                    <span class="ml-2 px-2 py-0.5 rounded-full bg-[#FFF8F1] border border-[#F3E8E2] text-[#901820] font-semibold">
                        {{ $adminUser->campus?->name ?? 'Unassigned' }}
                    </span>
                </div>
                <form action="{{ route('admin.super.admins.destroy', $adminUser) }}" method="POST" onsubmit="return confirm('Remove this campus admin?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-700 font-semibold hover:underline cursor-pointer">Remove</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
