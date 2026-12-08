@extends('admin.layout')

@section('content')
<h1 class="text-2xl font-bold text-[#901820] mb-6">Upload Achievements (Photos with Description)</h1>

<div class="bg-white rounded-sm border border-[#F3E8E2] p-6 mb-8 shadow-sm">
    <form action="{{ route('admin.achievements.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Title *</label>
                <input type="text" name="title" required class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Category *</label>
                <select name="category" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
                    <option value="Academics">Academics</option>
                    <option value="Sports">Sports</option>
                    <option value="Olympiads">Olympiads</option>
                    <option value="Cultural">Cultural</option>
                </select>
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Student Grade</label>
                <input type="text" name="student_grade" placeholder="e.g. Grade X" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Photo (JPG/PNG/WEBP)</label>
                <input type="file" name="photo" accept="image/*" class="w-full text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Short Summary *</label>
            <textarea name="summary" rows="2" required class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm"></textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Full Description *</label>
            <textarea name="body" rows="4" required class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm"></textarea>
        </div>
        <button type="submit" class="rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-6 py-2.5 text-xs font-semibold uppercase tracking-wider cursor-pointer">
            Upload Achievement
        </button>
    </form>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($achievements as $item)
        <div class="bg-white rounded-sm border border-[#F3E8E2] overflow-hidden shadow-sm flex flex-col justify-between">
            @if($item->featured_image_url)
                <img src="{{ $item->featured_image_url }}" alt="{{ $item->title }}" class="h-44 w-full object-cover">
            @endif
            <div class="p-4 flex-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#E88820]">{{ $item->category }}</span>
                <h3 class="font-bold text-[#901820] mt-1">{{ $item->title }}</h3>
                <p class="text-xs text-[#404040] mt-1">{{ $item->summary }}</p>
            </div>
            <div class="px-4 py-3 border-t border-[#F3E8E2] flex justify-end">
                <form action="{{ route('admin.achievements.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this achievement?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs text-red-700 font-semibold hover:underline cursor-pointer">Delete</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
