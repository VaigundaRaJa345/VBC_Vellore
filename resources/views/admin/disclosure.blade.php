@extends('admin.layout')

@section('content')
<h1 class="text-2xl font-bold text-[#901820] mb-2">Mandatory Disclosures (All 7 Sections)</h1>
<p class="text-sm text-[#404040] mb-6">Matches <code class="text-xs bg-white px-1.5 py-0.5 rounded border">vbcvellore.com/disclosures</code>. Upload PDFs or update details for any section below.</p>

@php
    $sectionTitles = [
        'A' => '1. GENERAL INFORMATION',
        'B' => '2. DOCUMENTS AND INFORMATION',
        'C' => '3. RESULT AND ACADEMICS',
        'X' => '4. RESULT CLASS: X',
        'XII' => '5. RESULT CLASS: XII',
        'D' => '6. STAFF (TEACHING)',
        'E' => '7. SCHOOL INFRASTRUCTURE',
    ];
@endphp

<div class="space-y-8">
    @foreach($sectionTitles as $code => $heading)
        <div class="bg-white rounded-sm border border-[#F3E8E2] overflow-hidden shadow-sm">
            <div class="bg-[#901820] text-white px-5 py-3 font-semibold">{{ $heading }}</div>
            <div class="divide-y divide-[#F3E8E2]">
                @foreach($sections->get($code, collect()) as $item)
                    <form action="{{ route('admin.disclosure.update', $item) }}" method="POST" enctype="multipart/form-data"
                          class="p-4 grid md:grid-cols-12 gap-3 items-center text-sm">
                        @csrf
                        <div class="md:col-span-5">
                            <span class="text-xs font-bold text-[#E88820] mr-1">{{ $item->sr_label ?? $item->sr_no }}</span>
                            <span class="font-medium text-[#333333]">{{ $item->title }}</span>
                        </div>

                        @if(in_array($code, ['B', 'C']))
                            <div class="md:col-span-5 flex flex-col gap-1">
                                <input type="file" name="document" accept=".pdf,image/*" class="text-xs">
                                @if($item->document_path)
                                    @php
                                        $docUrl = \Illuminate\Support\Str::startsWith($item->document_path, ['http://', 'https://'])
                                            ? $item->document_path
                                            : asset($item->document_path);
                                    @endphp
                                    <a href="{{ $docUrl }}" target="_blank" class="text-xs text-[#901820] font-semibold underline">View Document ↗</a>
                                @else
                                    <span class="text-[11px] text-[#404040]/70">Awaiting upload</span>
                                @endif
                            </div>
                        @elseif(in_array($code, ['X', 'XII']))
                            <div class="md:col-span-5 grid grid-cols-4 gap-2">
                                <input type="text" name="details" value="{{ $item->details }}" placeholder="Registered" class="rounded-sm border border-[#F3E8E2] px-2 py-1.5 text-xs">
                                <input type="text" name="extra" value="{{ $item->extra }}" placeholder="Passed" class="rounded-sm border border-[#F3E8E2] px-2 py-1.5 text-xs">
                                <input type="text" name="col3" value="{{ $item->col3 }}" placeholder="Pass %" class="rounded-sm border border-[#F3E8E2] px-2 py-1.5 text-xs">
                                <input type="text" name="col4" value="{{ $item->col4 }}" placeholder="Remarks" class="rounded-sm border border-[#F3E8E2] px-2 py-1.5 text-xs">
                            </div>
                        @elseif($code === 'D')
                            <div class="md:col-span-2">
                                <input type="text" name="details" value="{{ $item->details }}" placeholder="Strength"
                                       class="w-full rounded-sm border border-[#F3E8E2] px-2.5 py-1.5 text-xs">
                            </div>
                            <div class="md:col-span-3">
                                <input type="text" name="extra" value="{{ $item->extra }}" placeholder="Name & Qualifications"
                                       class="w-full rounded-sm border border-[#F3E8E2] px-2.5 py-1.5 text-xs">
                            </div>
                        @else
                            <div class="md:col-span-5">
                                <input type="text" name="details" value="{{ $item->details }}" placeholder="Details"
                                       class="w-full rounded-sm border border-[#F3E8E2] px-3 py-1.5 text-xs">
                            </div>
                        @endif

                        <div class="md:col-span-2 flex justify-end">
                            <button type="submit" class="rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-4 py-1.5 text-xs font-semibold cursor-pointer">
                                Save
                            </button>
                        </div>
                    </form>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endsection
