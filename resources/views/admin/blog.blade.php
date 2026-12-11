@extends('admin.layout')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-[#901820]">Campus Weekly Blog</h1>
        <p class="text-sm text-[#404040]">Submit weekly blogs with photos, videos, and social/article links for <strong>{{ $campus?->name }}</strong>. Posts go live after Super Admin approval.</p>
    </div>
    @if($publishedThisWeek)
        <span class="px-3 py-1.5 rounded-full bg-green-100 text-green-800 text-xs font-bold uppercase">Submitted This Week ✓</span>
    @else
        <span class="px-3 py-1.5 rounded-full bg-amber-100 text-amber-900 text-xs font-bold uppercase">Pending This Week's Blog</span>
    @endif
</div>

<div class="bg-white rounded-sm border border-[#F3E8E2] p-6 mb-8 shadow-sm">
    <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Blog Title *</label>
                <input type="text" name="title" required placeholder="e.g. How Daily Review & Test System Builds Exam Confidence" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Category *</label>
                <select name="category" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
                    @foreach(['Campus Life', 'Academics', 'Parenting', 'Events', 'Achievements'] as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Featured Image</label>
                <input type="file" name="photo" accept="image/*" class="text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Additional Blog Photos (Multiple)</label>
                <input type="file" name="gallery_photos[]" accept="image/*" multiple class="text-xs">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Upload Video (MP4/WebM)</label>
                <input type="file" name="video_file" accept="video/mp4,video/webm,video/quicktime" class="text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Or Video / YouTube Link</label>
                <input type="url" name="video_url" placeholder="https://www.youtube.com/watch?v=..." class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
            </div>
        </div>

        <div class="bg-[#FFF8F1] p-4 rounded-sm border border-[#F3E8E2] space-y-3">
            <p class="text-xs font-bold uppercase tracking-wider text-[#901820]">Social &amp; Related Article Links (Optional)</p>
            <div class="grid sm:grid-cols-3 gap-3">
                <input type="url" name="instagram_url" placeholder="Instagram Post/Reel URL" class="rounded-sm border border-[#F3E8E2] bg-white px-3 py-2 text-xs">
                <input type="url" name="facebook_url" placeholder="Facebook Post URL" class="rounded-sm border border-[#F3E8E2] bg-white px-3 py-2 text-xs">
                <input type="url" name="youtube_url" placeholder="YouTube Channel/Video URL" class="rounded-sm border border-[#F3E8E2] bg-white px-3 py-2 text-xs">
            </div>
            <div class="grid sm:grid-cols-3 gap-3">
                <input type="text" name="article_label" placeholder="Article Link Label (e.g. Read News Coverage)" class="rounded-sm border border-[#F3E8E2] bg-white px-3 py-2 text-xs">
                <input type="url" name="article_url" placeholder="External Article URL" class="sm:col-span-2 rounded-sm border border-[#F3E8E2] bg-white px-3 py-2 text-xs">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Short Summary *</label>
            <textarea name="summary" rows="2" required class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm"></textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Article Content *</label>
            <textarea name="body" rows="6" required class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm"></textarea>
        </div>
        <button type="submit" class="rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-6 py-2.5 text-xs font-semibold uppercase tracking-wider cursor-pointer">
            {{ auth()->user()->isSuperAdmin() ? 'Publish Blog Now →' : 'Submit for Super Admin Approval →' }}
        </button>
    </form>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($posts as $post)
        <div class="bg-white rounded-sm border border-[#F3E8E2] overflow-hidden shadow-sm flex flex-col justify-between">
            @if($post->featured_image_url)
                <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="h-44 w-full object-cover">
            @endif
            <div class="p-4 flex-1">
                <div class="flex items-center justify-between gap-2 mb-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#E88820]">{{ $post->category }}</span>
                    @if($post->status === 'approved')
                        <span class="px-2 py-0.5 rounded-full bg-green-100 text-green-800 text-[10px] font-bold uppercase">Approved</span>
                    @elseif($post->status === 'rejected')
                        <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-800 text-[10px] font-bold uppercase">Rejected</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-bold uppercase">Pending Approval</span>
                    @endif
                </div>
                <h3 class="font-bold text-[#901820] mt-1">{{ $post->title }}</h3>
                <p class="text-xs text-[#404040] mt-1">{{ $post->summary }}</p>
                @if($post->status === 'rejected' && $post->rejection_reason)
                    <div class="mt-2 p-2 rounded-sm bg-red-50 border border-red-200 text-[11px] text-red-800">
                        <strong>Rejection Reason:</strong> {{ $post->rejection_reason }}
                    </div>
                @endif
            </div>
            <div class="px-4 py-3 border-t border-[#F3E8E2] flex items-center justify-between text-xs">
                @if($post->status === 'approved')
                    <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="text-[#901820] font-semibold hover:underline">View Live ↗</a>
                @else
                    <span class="text-[#404040]/70 italic">Not public yet</span>
                @endif
                <form action="{{ route('admin.blog.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this blog post?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-700 font-semibold hover:underline cursor-pointer">Delete</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
