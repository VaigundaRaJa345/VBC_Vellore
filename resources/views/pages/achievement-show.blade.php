@extends('layouts.app')

@section('content')
<article class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <a href="{{ route('achievements') }}" class="text-xs font-semibold uppercase tracking-widest text-[#E88820] hover:text-[#901820]">← Back to Achievements</a>
        <div class="mt-6">
            <span class="inline-block text-[10px] font-semibold uppercase tracking-widest bg-[#901820] text-white px-3 py-1 rounded-sm mb-3">{{ $achievement->category }}</span>
            <h1 class="font-serif text-3xl md:text-5xl font-bold text-[#901820] mb-4">{{ $achievement->title }}</h1>
            @if($achievement->student_grade)
                <p class="text-sm text-[#404040] mb-6">Grade: <strong>{{ $achievement->student_grade }}</strong></p>
            @endif
            <div class="prose max-w-none text-[#333333] leading-relaxed whitespace-pre-line">
                {{ $achievement->body }}
            </div>
        </div>
    </div>
</article>
@endsection
