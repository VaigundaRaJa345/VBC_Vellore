@extends('admin.layout')

@section('content')
<h1 class="text-2xl font-bold text-[#901820] mb-6">Gallery (Photos with Description)</h1>

<div class="bg-white rounded-sm border border-[#F3E8E2] p-6 mb-8 shadow-sm">
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Title *</label>
                <input type="text" name="title" required class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Category *</label>
                <select name="category" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
                    @foreach(['Campus', 'Labs', 'Sports', 'Events', 'Classrooms'] as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Photo *</label>
                <input type="file" name="photo" accept="image/*" required class="w-full text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Description</label>
            <textarea name="description" rows="2" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm"></textarea>
        </div>
        <button type="submit" class="rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-6 py-2.5 text-xs font-semibold uppercase tracking-wider cursor-pointer">
            Upload Photo
        </button>
    </form>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($items as $item)
        <div class="bg-white rounded-sm border border-[#F3E8E2] overflow-hidden shadow-sm flex flex-col justify-between">
            <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" class="h-44 w-full object-cover">
            <div class="p-4 flex-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#E88820]">{{ $item->category }}</span>
                <h3 class="font-bold text-[#901820] mt-1">{{ $item->title }}</h3>
                @if($item->description)
                    <p class="text-xs text-[#404040] mt-1">{{ $item->description }}</p>
                @endif
            </div>
            <div class="px-4 py-3 border-t border-[#F3E8E2] flex justify-end">
                <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this photo?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs text-red-700 font-semibold hover:underline cursor-pointer">Delete</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
