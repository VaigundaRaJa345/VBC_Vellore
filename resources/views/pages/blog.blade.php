@extends('layouts.app')

@section('content')
<section class="bg-[#FFF8F1] py-16 border-b border-[#F3E8E2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Campus Journal</p>
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-[#901820] mb-4">Weekly Campus Blog</h1>
        <p class="text-base text-[#404040] max-w-3xl mb-6">
            Stories, academic insights, parenting tips, and weekly highlights from {{ \App\Models\SiteSetting::getValue('campus_name', config('campus.name')) }}.
        </p>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('blog') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider rounded-sm {{ !$activeCategory ? 'bg-[#901820] text-white' : 'bg-white border border-[#F3E8E2] text-[#333333]' }}">All</a>
            @foreach(['Campus Life', 'Academics', 'Parenting', 'Events', 'Achievements'] as $cat)
                <a href="{{ route('blog', ['category' => $cat]) }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider rounded-sm {{ $activeCategory === $cat ? 'bg-[#901820] text-white' : 'bg-white border border-[#F3E8E2] text-[#333333]' }}">{{ $cat }}</a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid md:grid-cols-3 gap-8">
            @forelse($posts as $post)
                <article class="rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] overflow-hidden flex flex-col justify-between shadow-sm">
                    <div>
                        @if($post->featured_image_url)
                            <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="h-48 w-full object-cover">
                        @endif
                        <div class="p-6">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="text-[10px] font-semibold uppercase tracking-widest bg-[#901820] text-white px-2.5 py-1 rounded-sm">{{ $post->category }}</span>
                                <span class="text-[11px] text-[#404040]">{{ optional($post->published_at)->format('M d, Y') }}</span>
                            </div>
                            <h2 class="font-serif text-xl font-bold text-[#901820] mb-2">{{ $post->title }}</h2>
                            <p class="text-sm text-[#404040] leading-relaxed">{{ $post->summary }}</p>
                        </div>
                    </div>
                    <div class="px-6 pb-6">
                        <a href="{{ route('blog.show', $post->slug) }}" class="text-xs font-semibold uppercase tracking-wider text-[#E88820] hover:text-[#901820]">
                            Read Article →
                        </a>
                    </div>
                </article>
            @empty
                <div class="md:col-span-3 text-center py-12 bg-[#FFF8F1] rounded-sm border border-[#F3E8E2]">
                    <p class="font-serif text-xl text-[#901820] mb-2">Weekly campus articles coming soon</p>
                    <p class="text-sm text-[#404040]">Our campus educators publish fresh insights and updates every week.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $posts->links() }}
        </div>
    </div>
</section>
@endsection
