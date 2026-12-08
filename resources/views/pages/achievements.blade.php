@extends('layouts.app')

@section('content')
<section class="bg-[#FFF8F1] py-16 border-b border-[#F3E8E2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Student Achievements</p>
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-[#901820] mb-4">Celebrating Excellence at Vellore</h1>
        <div class="flex flex-wrap gap-2 mt-6">
            <a href="{{ route('achievements') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider rounded-sm {{ !$activeCategory ? 'bg-[#901820] text-white' : 'bg-white border border-[#F3E8E2] text-[#333333]' }}">All</a>
            @foreach(['Academics', 'Sports', 'Olympiads', 'Cultural'] as $cat)
                <a href="{{ route('achievements', ['category' => $cat]) }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider rounded-sm {{ $activeCategory === $cat ? 'bg-[#901820] text-white' : 'bg-white border border-[#F3E8E2] text-[#333333]' }}">{{ $cat }}</a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid md:grid-cols-3 gap-8">
            @forelse($achievements as $item)
                <article class="rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] overflow-hidden flex flex-col justify-between">
                    <div>
                        @if($item->featured_image_url)
                            <img src="{{ $item->featured_image_url }}" alt="{{ $item->title }}" class="h-48 w-full object-cover">
                        @endif
                        <div class="p-6">
                            <span class="inline-block text-[10px] font-semibold uppercase tracking-widest bg-[#901820] text-white px-2.5 py-1 rounded-sm mb-3">{{ $item->category }}</span>
                            <h2 class="font-serif text-xl font-bold text-[#901820] mb-2">{{ $item->title }}</h2>
                            <p class="text-sm text-[#404040] mb-4">{{ $item->summary }}</p>
                        </div>
                    </div>
                    <div class="px-6 pb-6">
                        <a href="{{ route('achievements.show', $item->slug) }}" class="text-xs font-semibold uppercase tracking-wider text-[#E88820] hover:text-[#901820]">Read More →</a>
                    </div>
                </article>
            @empty
                <div class="md:col-span-3 text-center py-12 bg-[#FFF8F1] rounded-sm border border-[#F3E8E2]">
                    <p class="font-serif text-xl text-[#901820] mb-2">New achievements coming soon</p>
                    <p class="text-sm text-[#404040]">Published student stories from our Central Content Hub will appear here.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $achievements->links() }}
        </div>
    </div>
</section>
@endsection
