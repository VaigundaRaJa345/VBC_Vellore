@extends('layouts.app')

@section('content')
<section class="bg-[#FFF8F1] py-16 border-b border-[#F3E8E2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Campus Gallery</p>
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-[#901820] mb-4">A Day in the Life at Bodhi Vellore</h1>
        <p class="text-base text-[#404040] max-w-3xl mb-6">
            Explore our 78 classrooms, 6 laboratories, library, smart classrooms, sports grounds, and cultural celebrations.
        </p>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('gallery') }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider rounded-sm {{ !$activeCategory ? 'bg-[#901820] text-white' : 'bg-white border border-[#F3E8E2] text-[#333333]' }}">All</a>
            @foreach(['Campus', 'Labs', 'Sports', 'Events', 'Classrooms'] as $cat)
                <a href="{{ route('gallery', ['category' => $cat]) }}" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider rounded-sm {{ $activeCategory === $cat ? 'bg-[#901820] text-white' : 'bg-white border border-[#F3E8E2] text-[#333333]' }}">{{ $cat }}</a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($items as $item)
                <div class="rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] overflow-hidden shadow-sm">
                    <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" class="h-56 w-full object-cover">
                    <div class="p-5">
                        <span class="text-[10px] font-semibold uppercase tracking-widest text-[#E88820]">{{ $item->category }}</span>
                        <h2 class="font-serif text-xl font-bold text-[#901820] mt-1">{{ $item->title }}</h2>
                        @if($item->description)
                            <p class="text-sm text-[#404040] mt-2">{{ $item->description }}</p>
                        @endif
                    </div>
                </div>
            @empty
                @foreach(config('campus.infrastructure') as $item)
                    <div class="rounded-sm border border-[#F3E8E2] bg-[#FFF8F1] p-8 text-center">
                        <div class="h-36 rounded-sm bg-[#901820]/10 flex items-center justify-center mb-4">
                            <span class="font-serif text-2xl font-bold text-[#901820]">{{ $item }}</span>
                        </div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-[#E88820]">{{ config('campus.short_name') }}</p>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>
@endsection
