@extends('admin.layout')

@section('content')
<h1 class="text-3xl font-bold text-[#901820] mb-2">Campus Dashboard</h1>
<p class="text-sm text-[#404040] mb-6">Managing content &amp; analytics for <strong>{{ $campus?->name ?? 'Velammal Bodhi Campus – Vellore' }}</strong>.</p>

{{-- Weekly Blog Reminder Banner (every Monday or when pending this week) --}}
@if(!$publishedBlogThisWeek && $isMonday)
    <div class="mb-6 rounded-sm bg-amber-50 border-l-4 border-[#E88820] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#901820]">Monday Weekly Blog Reminder</p>
            <p class="text-sm text-[#333333]">It's Monday! Please write and publish this week's blog article for your campus.</p>
        </div>
        <a href="{{ route('admin.blog') }}" class="shrink-0 rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-4 py-2 text-xs font-semibold uppercase tracking-wider">
            Write Blog Now →
        </a>
    </div>
@endif

{{-- Unread Notifications / Custom Messages from Super Admin --}}
@if($unreadMessages->isNotEmpty())
    <div class="mb-6 space-y-3">
        @foreach($unreadMessages as $msg)
            <div class="rounded-sm bg-white border border-[#E88820] border-l-4 border-l-[#901820] p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="px-2 py-0.5 rounded-full bg-[#901820] text-white text-[10px] font-bold uppercase">
                            {{ $msg->sender ? 'From Super Admin' : 'System Reminder' }}
                        </span>
                        <span class="text-xs text-[#404040]">{{ $msg->created_at->diffForHumans() }}</span>
                    </div>
                    <h3 class="font-bold text-[#901820] text-sm">{{ $msg->subject }}</h3>
                    <p class="text-xs text-[#333333] mt-0.5">{{ $msg->message }}</p>
                </div>
                <form action="{{ route('admin.messages.read', $msg) }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="rounded-sm border border-[#901820] text-[#901820] hover:bg-[#901820] hover:text-white px-3 py-1.5 text-xs font-semibold cursor-pointer transition">
                        Mark Read ✓
                    </button>
                </form>
            </div>
        @endforeach
    </div>
@endif

{{-- Live & Traffic Analytics --}}
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#E88820]">Live Users (5m)</p>
            <span class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse"></span>
        </div>
        <p class="text-3xl font-bold text-[#901820] mt-2">{{ $liveUsers }}</p>
        <p class="text-[11px] text-[#404040] mt-1">Active right now</p>
    </div>

    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#E88820]">Total Site Visits</p>
        <p class="text-3xl font-bold text-[#901820] mt-2">{{ number_format($totalVisits) }}</p>
        <p class="text-[11px] text-[#404040] mt-1">{{ number_format($todayVisits) }} today · {{ number_format($uniqueVisitors) }} unique</p>
    </div>

    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#E88820]">Enquiries Received</p>
        <p class="text-3xl font-bold text-[#901820] mt-2">{{ number_format($totalEnquiries) }}</p>
        <p class="text-[11px] text-[#404040] mt-1">{{ number_format($todayEnquiries) }} submitted today</p>
    </div>

    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#E88820]">Active Event Pop-up</p>
        <p class="text-lg font-bold text-[#901820] mt-2 truncate">{{ $activePopup ? $activePopup->title : 'None (Enquiry Modal)' }}</p>
        <a href="{{ route('admin.popups') }}" class="text-[11px] text-[#E88820] font-semibold hover:underline mt-1 inline-block">Manage Pop-ups →</a>
    </div>
</div>

{{-- CMS Quick Counts --}}
<div class="grid sm:grid-cols-4 gap-5 mb-8">
    <a href="{{ route('admin.blog') }}" class="bg-white rounded-sm border border-[#F3E8E2] p-5 shadow-sm hover:border-[#E88820] transition">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#404040]">Weekly Blog</p>
        <p class="text-2xl font-bold text-[#901820] mt-1">{{ $blogCount }}</p>
        <p class="text-[11px] mt-1 {{ $publishedBlogThisWeek ? 'text-green-700 font-semibold' : 'text-[#E88820] font-semibold' }}">
            {{ $publishedBlogThisWeek ? 'This week published ✓' : 'Pending this week' }}
        </p>
    </a>
    <a href="{{ route('admin.achievements') }}" class="bg-white rounded-sm border border-[#F3E8E2] p-5 shadow-sm hover:border-[#E88820] transition">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#404040]">Achievements</p>
        <p class="text-2xl font-bold text-[#901820] mt-1">{{ $achievementsCount }}</p>
    </a>
    <a href="{{ route('admin.disclosure') }}" class="bg-white rounded-sm border border-[#F3E8E2] p-5 shadow-sm hover:border-[#E88820] transition">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#404040]">Disclosure Docs</p>
        <p class="text-2xl font-bold text-[#901820] mt-1">{{ $disclosuresUploaded }}</p>
    </a>
    <a href="{{ route('admin.gallery') }}" class="bg-white rounded-sm border border-[#F3E8E2] p-5 shadow-sm hover:border-[#E88820] transition">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#404040]">Gallery Photos</p>
        <p class="text-2xl font-bold text-[#901820] mt-1">{{ $galleryCount }}</p>
    </a>
</div>

{{-- Locations & Top Pages --}}
<div class="grid lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-sm border border-[#F3E8E2] overflow-hidden shadow-sm">
        <div class="bg-[#901820] text-white px-5 py-3 text-sm font-semibold">Visitor Locations</div>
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

    <div class="bg-white rounded-sm border border-[#F3E8E2] overflow-hidden shadow-sm">
        <div class="bg-[#901820] text-white px-5 py-3 text-sm font-semibold">Top Visited Pages</div>
        <div class="divide-y divide-[#F3E8E2] text-sm">
            @forelse($topPages as $page)
                <div class="px-5 py-3 flex items-center justify-between">
                    <span class="font-mono text-xs text-[#333333]">{{ $page->path }}</span>
                    <span class="font-bold text-[#901820]">{{ number_format($page->visits) }} views</span>
                </div>
            @empty
                <div class="px-5 py-4 text-xs text-[#404040]">No page visits recorded yet.</div>
            @endforelse
        </div>
    </div>
</div>

{{-- Recent Enquiries --}}
<div class="bg-white rounded-sm border border-[#F3E8E2] overflow-hidden shadow-sm">
    <div class="bg-[#901820] text-white px-5 py-3 text-sm font-semibold">Recent Enquiries Tracked</div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#FFF8F1] uppercase tracking-wider text-[#901820]">
                <tr>
                    <th class="px-4 py-2.5">Page</th>
                    <th class="px-4 py-2.5">Grade</th>
                    <th class="px-4 py-2.5">Source</th>
                    <th class="px-4 py-2.5">Location</th>
                    <th class="px-4 py-2.5">Time</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3E8E2]">
                @forelse($recentEnquiries as $enq)
                    <tr>
                        <td class="px-4 py-2.5 font-mono">{{ $enq->page_path }}</td>
                        <td class="px-4 py-2.5">{{ $enq->grade ?: '—' }}</td>
                        <td class="px-4 py-2.5">{{ $enq->lead_source }} @if($enq->utm_source) ({{ $enq->utm_source }}) @endif</td>
                        <td class="px-4 py-2.5">{{ $enq->city ?: 'Unknown' }}, {{ $enq->country ?: 'Unknown' }}</td>
                        <td class="px-4 py-2.5 text-[#404040]">{{ $enq->created_at->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-4 text-center text-[#404040]">No enquiries logged yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
