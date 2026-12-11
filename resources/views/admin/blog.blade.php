@extends('admin.layout')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-[#901820]">Campus Weekly Blog</h1>
        <p class="text-sm text-[#404040]">Publish a weekly article for <strong>{{ $campus?->name }}</strong>. Reminders are sent every Monday.</p>
    </div>
    @if($publishedThisWeek)
        <span class="px-3 py-1.5 rounded-full bg-green-100 text-green-800 text-xs font-bold uppercase">This Week's Blog Published ✓</span>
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
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Featured Image (Optional)</label>
            <input type="file" name="photo" accept="image/*" class="text-xs">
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
            Publish Weekly Blog →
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
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#E88820]">{{ $post->category }}</span>
                <h3 class="font-bold text-[#901820] mt-1">{{ $post->title }}</h3>
                <p class="text-xs text-[#404040] mt-1">{{ $post->summary }}</p>
            </div>
            <div class="px-4 py-3 border-t border-[#F3E8E2] flex items-center justify-between text-xs">
                <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="text-[#901820] font-semibold hover:underline">View ↗</a>
                <form action="{{ route('admin.blog.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this blog post?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-700 font-semibold hover:underline cursor-pointer">Delete</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
