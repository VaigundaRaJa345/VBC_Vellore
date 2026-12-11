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

            <div class="prose max-w-none text-[#333333] leading-relaxed whitespace-pre-line mb-8">
                {{ $post->body }}
            </div>

            {{-- Video Upload or YouTube Embed --}}
            @if($post->video_path)
                <div class="mb-8 rounded-sm overflow-hidden border border-[#F3E8E2] bg-black">
                    <video controls class="w-full max-h-[460px]">
                        <source src="{{ asset($post->video_path) }}">
                    </video>
                </div>
            @elseif($post->video_url)
                @php
                    $ytId = null;
                    if (str_contains($post->video_url, 'youtube.com')) {
                        parse_str((string) parse_url($post->video_url, PHP_URL_QUERY), $q);
                        $ytId = $q['v'] ?? null;
                    } elseif (str_contains($post->video_url, 'youtu.be/')) {
                        $ytId = trim((string) parse_url($post->video_url, PHP_URL_PATH), '/');
                    }
                @endphp
                @if($ytId)
                    <div class="aspect-video w-full mb-8 rounded-sm overflow-hidden border border-[#F3E8E2] bg-black">
                        <iframe src="https://www.youtube.com/embed/{{ $ytId }}" class="w-full h-full" allowfullscreen></iframe>
                    </div>
                @else
                    <div class="mb-8">
                        <a href="{{ $post->video_url }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 rounded-sm bg-[#901820] text-white px-5 py-2.5 text-xs font-semibold uppercase tracking-wider">
                            Watch Related Video ↗
                        </a>
                    </div>
                @endif
            @endif

            {{-- Additional Gallery Images --}}
            @if(!empty($post->gallery_images))
                <div class="mb-8">
                    <h2 class="font-serif text-2xl font-bold text-[#901820] mb-4">Photo Highlights</h2>
                    <div class="grid sm:grid-cols-2 gap-4">
                        @foreach($post->gallery_images as $imgUrl)
                            <img src="{{ $imgUrl }}" alt="{{ $post->title }}" class="w-full h-60 object-cover rounded-sm border border-[#F3E8E2]">
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- External Social / Article Links --}}
            @if(!empty($post->external_links))
                <div class="pt-6 border-t border-[#F3E8E2]">
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#901820] mb-3">Related Links &amp; Social Posts</p>
                    <div class="flex flex-wrap gap-3">
                        @foreach($post->external_links as $link)
                            <a href="{{ $link['url'] }}" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-1.5 rounded-sm bg-[#FFF8F1] border border-[#F3E8E2] hover:border-[#E88820] px-4 py-2 text-xs font-semibold text-[#901820] transition">
                                {{ $link['label'] }} ↗
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</article>
@endsection
