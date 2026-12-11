@extends('admin.layout')

@section('content')
<div class="mb-6">
    <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-[#E88820] mb-1">Super Admin Moderation</p>
    <h1 class="text-3xl font-bold text-[#901820]">Blog Approval Queue</h1>
    <p class="text-sm text-[#404040] mt-1">Review, edit, approve, or reject (with reason) blog posts submitted by all campus admins.</p>
</div>

<div class="flex flex-wrap gap-2 mb-6">
    <a href="{{ route('admin.super.blogs', ['status' => 'pending']) }}" class="px-4 py-2 rounded-sm text-xs font-semibold uppercase tracking-wider {{ $activeStatus === 'pending' ? 'bg-[#901820] text-white' : 'bg-white border border-[#F3E8E2]' }}">
        Pending ({{ $pendingCount }})
    </a>
    <a href="{{ route('admin.super.blogs', ['status' => 'approved']) }}" class="px-4 py-2 rounded-sm text-xs font-semibold uppercase tracking-wider {{ $activeStatus === 'approved' ? 'bg-[#901820] text-white' : 'bg-white border border-[#F3E8E2]' }}">
        Approved ({{ $approvedCount }})
    </a>
    <a href="{{ route('admin.super.blogs', ['status' => 'rejected']) }}" class="px-4 py-2 rounded-sm text-xs font-semibold uppercase tracking-wider {{ $activeStatus === 'rejected' ? 'bg-[#901820] text-white' : 'bg-white border border-[#F3E8E2]' }}">
        Rejected ({{ $rejectedCount }})
    </a>
    <a href="{{ route('admin.super.blogs', ['status' => 'all']) }}" class="px-4 py-2 rounded-sm text-xs font-semibold uppercase tracking-wider {{ $activeStatus === 'all' ? 'bg-[#901820] text-white' : 'bg-white border border-[#F3E8E2]' }}">
        All
    </a>
</div>

<div class="space-y-6">
    @forelse($posts as $post)
        <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="px-2 py-0.5 rounded-full bg-[#FFF8F1] border border-[#F3E8E2] text-[10px] font-bold uppercase text-[#901820]">
                            {{ $post->campus?->name ?? 'Campus' }}
                        </span>
                        <span class="text-[11px] font-semibold uppercase text-[#E88820]">{{ $post->category }}</span>
                        <span class="text-[11px] text-[#404040]">by {{ $post->author?->email ?? 'Admin' }}</span>
                    </div>
                    <h2 class="text-xl font-bold text-[#901820]">{{ $post->title }}</h2>
                    <p class="text-xs text-[#404040] mt-1">{{ $post->summary }}</p>
                </div>

                @if($post->status === 'approved')
                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs font-bold uppercase">Approved</span>
                @elseif($post->status === 'rejected')
                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold uppercase">Rejected</span>
                @else
                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-bold uppercase">Pending Approval</span>
                @endif
            </div>

            <div class="text-sm text-[#333333] bg-[#FFF8F1] p-4 rounded-sm border border-[#F3E8E2] mb-4 whitespace-pre-line">
                {{ $post->body }}
            </div>

            @if($post->featured_image_url || !empty($post->gallery_images) || $post->video_url || $post->video_path || !empty($post->external_links))
                <div class="mb-4 flex flex-wrap gap-3 text-xs">
                    @if($post->featured_image_url)
                        <a href="{{ $post->featured_image_url }}" target="_blank" class="underline text-[#901820] font-semibold">Featured Image ↗</a>
                    @endif
                    @if($post->video_path)
                        <a href="{{ asset($post->video_path) }}" target="_blank" class="underline text-[#901820] font-semibold">Uploaded Video ↗</a>
                    @endif
                    @if($post->video_url)
                        <a href="{{ $post->video_url }}" target="_blank" class="underline text-[#901820] font-semibold">Video Link ↗</a>
                    @endif
                    @foreach($post->external_links ?? [] as $link)
                        <a href="{{ $link['url'] }}" target="_blank" class="underline text-[#E88820] font-semibold">{{ $link['label'] }} ↗</a>
                    @endforeach
                </div>
            @endif

            {{-- Actions: Approve, Edit, Reject with Reason --}}
            <div class="flex flex-wrap items-start gap-3 pt-4 border-t border-[#F3E8E2]">
                @if($post->status !== 'approved')
                    <form action="{{ route('admin.super.blogs.approve', $post) }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-sm bg-green-700 hover:bg-green-800 text-white px-4 py-2 text-xs font-semibold uppercase tracking-wider cursor-pointer">
                            Approve &amp; Publish ✓
                        </button>
                    </form>
                @endif

                <button type="button" onclick="document.getElementById('edit-blog-{{ $post->id }}').classList.toggle('hidden')"
                        class="rounded-sm border border-[#901820] text-[#901820] hover:bg-[#901820]/5 px-4 py-2 text-xs font-semibold uppercase tracking-wider cursor-pointer">
                    Edit Blog
                </button>

                <form action="{{ route('admin.super.blogs.reject', $post) }}" method="POST" class="flex-1 flex flex-wrap sm:flex-nowrap gap-2 min-w-[260px]">
                    @csrf
                    <input type="text" name="rejection_reason" required placeholder="Reason for rejecting (sent to school admin)..."
                           class="flex-1 rounded-sm border border-red-300 px-3 py-2 text-xs focus:outline-none focus:border-red-600">
                    <button type="submit" class="rounded-sm bg-red-700 hover:bg-red-800 text-white px-4 py-2 text-xs font-semibold uppercase tracking-wider cursor-pointer">
                        Reject ✕
                    </button>
                </form>
            </div>

            {{-- Expandable Edit Form --}}
            <form id="edit-blog-{{ $post->id }}" action="{{ route('admin.super.blogs.update', $post) }}" method="POST"
                  class="hidden mt-4 pt-4 border-t border-[#F3E8E2] space-y-3 bg-[#FFF8F1] p-4 rounded-sm">
                @csrf
                <div class="grid sm:grid-cols-3 gap-3">
                    <input type="text" name="title" value="{{ $post->title }}" required class="sm:col-span-2 rounded-sm border border-[#F3E8E2] bg-white px-3 py-2 text-xs">
                    <input type="text" name="category" value="{{ $post->category }}" required class="rounded-sm border border-[#F3E8E2] bg-white px-3 py-2 text-xs">
                </div>
                <input type="url" name="video_url" value="{{ $post->video_url }}" placeholder="Video URL" class="w-full rounded-sm border border-[#F3E8E2] bg-white px-3 py-2 text-xs">
                <textarea name="summary" rows="2" required class="w-full rounded-sm border border-[#F3E8E2] bg-white px-3 py-2 text-xs">{{ $post->summary }}</textarea>
                <textarea name="body" rows="4" required class="w-full rounded-sm border border-[#F3E8E2] bg-white px-3 py-2 text-xs">{{ $post->body }}</textarea>
                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                        <input type="checkbox" name="approve_now" value="1">
                        Save &amp; Approve immediately
                    </label>
                    <button type="submit" class="rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-5 py-2 text-xs font-semibold uppercase tracking-wider cursor-pointer">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    @empty
        <div class="bg-white rounded-sm border border-[#F3E8E2] p-10 text-center text-sm text-[#404040]">
            No blog posts in this queue.
        </div>
    @endforelse
</div>
@endsection
