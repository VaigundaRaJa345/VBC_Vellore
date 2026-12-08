@extends('admin.layout')

@section('content')
<h1 class="text-2xl font-bold text-[#901820] mb-2">Events &amp; Pop-ups (One Pop-up at a Time)</h1>
<p class="text-sm text-[#404040] mb-6">Upload an Event or Announcement Pop-up image. Activating a pop-up automatically deactivates any other active pop-up so only one shows at a time.</p>

<div class="bg-white rounded-sm border border-[#F3E8E2] p-6 mb-8 shadow-sm">
    <form action="{{ route('admin.popups.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Event / Pop-up Title *</label>
                <input type="text" name="title" required class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Optional Click Link (URL)</label>
                <input type="url" name="link_url" placeholder="https://vbcvellore.com/enquire" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4 items-center">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Pop-up Image *</label>
                <input type="file" name="photo" accept="image/*" required class="w-full text-sm">
            </div>
            <label class="inline-flex items-center gap-2 text-sm font-medium mt-4 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-[#F3E8E2]">
                Set as the active pop-up now
            </label>
        </div>
        <button type="submit" class="rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-6 py-2.5 text-xs font-semibold uppercase tracking-wider cursor-pointer">
            Upload Event Pop-up
        </button>
    </form>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($popups as $popup)
        <div class="bg-white rounded-sm border {{ $popup->is_active ? 'border-[#E88820] ring-2 ring-[#E88820]/30' : 'border-[#F3E8E2]' }} overflow-hidden shadow-sm flex flex-col justify-between">
            <img src="{{ asset($popup->image_path) }}" alt="{{ $popup->title }}" class="h-48 w-full object-contain bg-[#FFF8F1]">
            <div class="p-4">
                <div class="flex items-center justify-between gap-2 mb-1">
                    <h3 class="font-bold text-[#901820] truncate">{{ $popup->title }}</h3>
                    @if($popup->is_active)
                        <span class="px-2 py-0.5 rounded-full bg-green-100 text-green-800 text-[10px] font-bold uppercase">Active</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-[10px] font-bold uppercase">Inactive</span>
                    @endif
                </div>
                @if($popup->link_url)
                    <p class="text-xs text-[#404040] truncate">{{ $popup->link_url }}</p>
                @endif
            </div>
            <div class="px-4 py-3 border-t border-[#F3E8E2] flex items-center justify-between gap-2">
                @if($popup->is_active)
                    <form action="{{ route('admin.popups.deactivate', $popup) }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs font-semibold text-[#404040] hover:underline cursor-pointer">Deactivate</button>
                    </form>
                @else
                    <form action="{{ route('admin.popups.activate', $popup) }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs font-semibold text-[#E88820] hover:underline cursor-pointer">Activate (Set Live)</button>
                    </form>
                @endif
                <form action="{{ route('admin.popups.destroy', $popup) }}" method="POST" onsubmit="return confirm('Delete this pop-up?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs text-red-700 font-semibold hover:underline cursor-pointer">Delete</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
