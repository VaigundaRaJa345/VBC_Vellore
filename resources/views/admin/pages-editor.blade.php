@extends('admin.layout')

@section('content')
<h1 class="text-2xl font-bold text-[#901820] mb-1">Pages &amp; Modules Content Editor</h1>
<p class="text-sm text-[#404040] mb-8">Edit headings and descriptions across About, Academics, Skill Development, Admissions, and Contact for <strong>{{ $campus?->name }}</strong>.</p>

<form action="{{ route('admin.pages.update') }}" method="POST" class="space-y-6 max-w-4xl">
    @csrf

    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-[#901820]">About Page</h2>
        <div>
            <label class="block text-xs font-semibold uppercase mb-1">Heading</label>
            <input type="text" name="about_title" value="{{ $pages['about_title'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase mb-1">Intro Summary</label>
            <textarea name="about_intro" rows="2" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">{{ $pages['about_intro'] }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase mb-1">Philosophy &amp; Legacy</label>
            <textarea name="about_philosophy" rows="3" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">{{ $pages['about_philosophy'] }}</textarea>
        </div>
    </div>

    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-[#901820]">Academics Page</h2>
        <input type="text" name="academics_title" value="{{ $pages['academics_title'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
        <textarea name="academics_intro" rows="2" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">{{ $pages['academics_intro'] }}</textarea>
    </div>

    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-[#901820]">Skill Development Page</h2>
        <input type="text" name="skills_title" value="{{ $pages['skills_title'] }}" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
        <textarea name="skills_intro" rows="2" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">{{ $pages['skills_intro'] }}</textarea>
    </div>

    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-[#901820]">Admissions &amp; Contact Pages</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            <input type="text" name="admissions_title" value="{{ $pages['admissions_title'] }}" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            <input type="text" name="contact_hours" value="{{ $pages['contact_hours'] }}" placeholder="Office Hours" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
        </div>
        <textarea name="admissions_intro" rows="2" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">{{ $pages['admissions_intro'] }}</textarea>
    </div>

    <button type="submit" class="rounded-sm bg-[#901820] hover:bg-[#6E1118] text-white px-8 py-3 text-xs font-semibold uppercase tracking-widest cursor-pointer">
        Save Page Content
    </button>
</form>
@endsection
