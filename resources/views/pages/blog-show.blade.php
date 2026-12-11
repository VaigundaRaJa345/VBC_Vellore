@extends('layouts.app')

@section('content')
<article class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <a href="{{ route('blog') }}" class="text-xs font-semibold uppercase tracking-widest text-[#E88820] hover:text-[#901820]">← Back to Weekly Blog</a>
        <div class="mt-6">
            <div class="flex items-center gap-3 mb-3">
                <span class="inline-block text-[10px] font-semibold uppercase tracking-widest bg-[#901820] text-white px-3 py-1 rounded-sm">{{ $post->category }}</span>
                <span class="text-xs text-[#404040]">{{ optional($post->published_at)->format('F d, Y') }}</span>
            </div>
            <h1 class="font-serif text-3xl md:text-5xl font-bold text-[#901820] mb-6">{{ $post->title }}</h1>
            @if($post->featured_image_url)
                <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="w-full max-h-[460px] object-cover rounded-sm mb-8 border border-[#F3E8E2]">
            @endif
            <div class="prose max-w-none text-[#333333] leading-relaxed whitespace-pre-line">
                {{ $post->body }}
            </div>
        </div>
    </div>
</article>
@endsection
