@extends('layouts.app')

@section('content')
@php
    $secA = $sections->get('A', collect());
    $affNo = optional($secA->firstWhere('sr_no', 2))->details ?: '1930923';
    $schoolCode = optional($secA->firstWhere('sr_no', 3))->details ?: '56480';
@endphp

<section class="bg-[#FFF8F1] py-16 border-b border-[#F3E8E2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#E88820] mb-2">Official Information</p>
            <h1 class="font-serif text-4xl font-bold text-[#901820] mb-3">CBSE Mandatory Disclosures</h1>
            <p class="text-sm text-[#404040]">{{ config('campus.name') }} · {{ config('campus.address') }}</p>
            <div class="flex flex-wrap gap-6 mt-4 text-xs text-[#404040]">
                <span><strong>Affiliation No.:</strong> {{ $affNo }}</span>
                <span><strong>School Code:</strong> {{ $schoolCode }}</span>
                <span><strong>Location:</strong> Vellore, Tamil Nadu</span>
            </div>
        </div>
        <button type="button" onclick="window.print()"
                class="shrink-0 rounded-sm bg-[#901820] hover:bg-[#6E1118] text-white px-5 py-2.5 text-xs font-semibold uppercase tracking-wider cursor-pointer print:hidden">
            Print / Save PDF
        </button>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-12 text-sm">

        {{-- 1. GENERAL INFORMATION --}}
        <div class="border border-[#F3E8E2] rounded-sm overflow-hidden">
            <div class="bg-[#901820] text-white px-6 py-3 font-serif text-lg font-semibold">GENERAL INFORMATION:</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-[#FFF8F1] text-xs uppercase tracking-wider text-[#901820]">
                        <tr>
                            <th class="px-6 py-3 w-20">S.No</th>
                            <th class="px-6 py-3">Information</th>
                            <th class="px-6 py-3">Details</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3E8E2]">
                        @foreach($sections->get('A', collect()) as $row)
                            <tr>
                                <td class="px-6 py-3 font-semibold">{{ $row->sr_label ?? $row->sr_no }}</td>
                                <td class="px-6 py-3 font-medium text-[#333333]">{{ $row->title }}</td>
                                <td class="px-6 py-3 text-[#404040]">{{ $row->details ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 2. DOCUMENTS AND INFORMATION --}}
        <div class="border border-[#F3E8E2] rounded-sm overflow-hidden">
            <div class="bg-[#901820] text-white px-6 py-3 font-serif text-lg font-semibold">DOCUMENTS AND INFORMATION:</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-[#FFF8F1] text-xs uppercase tracking-wider text-[#901820]">
                        <tr>
                            <th class="px-6 py-3 w-20">S.No</th>
                            <th class="px-6 py-3">Document Name</th>
                            <th class="px-6 py-3 w-48">Upload Document</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3E8E2]">
                        @foreach($sections->get('B', collect()) as $row)
                            <tr>
                                <td class="px-6 py-3 font-semibold">{{ $row->sr_label ?? $row->sr_no }}</td>
                                <td class="px-6 py-3 font-medium text-[#333333]">{{ $row->title }}</td>
                                <td class="px-6 py-3">
                                    @if($row->document_path)
                                        @php
                                            $docUrl = \Illuminate\Support\Str::startsWith($row->document_path, ['http://', 'https://'])
                                                ? $row->document_path
                                                : asset($row->document_path);
                                        @endphp
                                        <a href="{{ $docUrl }}" target="_blank" rel="noopener"
                                           class="inline-flex items-center gap-1 rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-3 py-1 text-xs font-semibold">
                                            View Document ↗
                                        </a>
                                    @else
                                        <span class="text-xs text-[#404040]/70 italic">Awaiting upload</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 3. RESULT AND ACADEMICS --}}
        <div class="border border-[#F3E8E2] rounded-sm overflow-hidden">
            <div class="bg-[#901820] text-white px-6 py-3 font-serif text-lg font-semibold">RESULT AND ACADEMICS</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-[#FFF8F1] text-xs uppercase tracking-wider text-[#901820]">
                        <tr>
                            <th class="px-6 py-3 w-20">S.No</th>
                            <th class="px-6 py-3">Document Name</th>
                            <th class="px-6 py-3 w-48">Upload Document</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3E8E2]">
                        @foreach($sections->get('C', collect()) as $row)
                            <tr>
                                <td class="px-6 py-3 font-semibold">{{ $row->sr_label ?? $row->sr_no }}</td>
                                <td class="px-6 py-3 font-medium text-[#333333]">{{ $row->title }}</td>
                                <td class="px-6 py-3">
                                    @if($row->document_path)
                                        @php
                                            $docUrl = \Illuminate\Support\Str::startsWith($row->document_path, ['http://', 'https://'])
                                                ? $row->document_path
                                                : asset($row->document_path);
                                        @endphp
                                        <a href="{{ $docUrl }}" target="_blank" rel="noopener"
                                           class="inline-flex items-center gap-1 rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-3 py-1 text-xs font-semibold">
                                            View Document ↗
                                        </a>
                                    @else
                                        <span class="text-xs text-[#404040]/70 italic">Awaiting upload</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 4. RESULT CLASS: X --}}
        <div class="border border-[#F3E8E2] rounded-sm overflow-hidden">
            <div class="bg-[#901820] text-white px-6 py-3 font-serif text-lg font-semibold">RESULT CLASS: X</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-[#FFF8F1] text-xs uppercase tracking-wider text-[#901820]">
                        <tr>
                            <th class="px-6 py-3">Year</th>
                            <th class="px-6 py-3">Registered Students</th>
                            <th class="px-6 py-3">Passed Students</th>
                            <th class="px-6 py-3">Pass %</th>
                            <th class="px-6 py-3">Remarks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3E8E2]">
                        @foreach($sections->get('X', collect()) as $row)
                            <tr>
                                <td class="px-6 py-3 font-semibold text-[#333333]">{{ $row->title }}</td>
                                <td class="px-6 py-3 text-[#404040]">{{ $row->details }}</td>
                                <td class="px-6 py-3 text-[#404040]">{{ $row->extra }}</td>
                                <td class="px-6 py-3 font-semibold text-[#901820]">{{ $row->col3 }}</td>
                                <td class="px-6 py-3 text-[#404040]">{{ $row->col4 ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 5. RESULT CLASS: XII --}}
        <div class="border border-[#F3E8E2] rounded-sm overflow-hidden">
            <div class="bg-[#901820] text-white px-6 py-3 font-serif text-lg font-semibold">RESULT CLASS: XII</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-[#FFF8F1] text-xs uppercase tracking-wider text-[#901820]">
                        <tr>
                            <th class="px-6 py-3">Year</th>
                            <th class="px-6 py-3">Registered Students</th>
                            <th class="px-6 py-3">Passed Students</th>
                            <th class="px-6 py-3">Pass %</th>
                            <th class="px-6 py-3">Remarks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3E8E2]">
                        @foreach($sections->get('XII', collect()) as $row)
                            <tr>
                                <td class="px-6 py-3 font-semibold text-[#333333]">{{ $row->title }}</td>
                                <td class="px-6 py-3 text-[#404040]">{{ $row->details }}</td>
                                <td class="px-6 py-3 text-[#404040]">{{ $row->extra }}</td>
                                <td class="px-6 py-3 font-semibold text-[#901820]">{{ $row->col3 }}</td>
                                <td class="px-6 py-3 text-[#404040]">{{ $row->col4 ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 6. STAFF (TEACHING) --}}
        <div class="border border-[#F3E8E2] rounded-sm overflow-hidden">
            <div class="bg-[#901820] text-white px-6 py-3 font-serif text-lg font-semibold">STAFF (TEACHING):</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-[#FFF8F1] text-xs uppercase tracking-wider text-[#901820]">
                        <tr>
                            <th class="px-6 py-3 w-20">S.No</th>
                            <th class="px-6 py-3">Information</th>
                            <th class="px-6 py-3">NUMBER/STRENGTH</th>
                            <th class="px-6 py-3">NAME AND QUALIFICATIONS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3E8E2]">
                        @foreach($sections->get('D', collect()) as $row)
                            <tr>
                                <td class="px-6 py-3 font-semibold">{{ $row->sr_label ?? $row->sr_no }}</td>
                                <td class="px-6 py-3 font-medium text-[#333333]">{{ $row->title }}</td>
                                <td class="px-6 py-3 text-[#404040]">{{ $row->details ?: '—' }}</td>
                                <td class="px-6 py-3 text-[#404040]">{{ $row->extra ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 7. SCHOOL INFRASTRUCTURE --}}
        <div class="border border-[#F3E8E2] rounded-sm overflow-hidden">
            <div class="bg-[#901820] text-white px-6 py-3 font-serif text-lg font-semibold">SCHOOL INFRASTRUCTURE:</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-[#FFF8F1] text-xs uppercase tracking-wider text-[#901820]">
                        <tr>
                            <th class="px-6 py-3 w-20">S.No</th>
                            <th class="px-6 py-3">Information</th>
                            <th class="px-6 py-3">Details</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3E8E2]">
                        @foreach($sections->get('E', collect()) as $row)
                            <tr>
                                <td class="px-6 py-3 font-semibold">{{ $row->sr_label ?? $row->sr_no }}</td>
                                <td class="px-6 py-3 font-medium text-[#333333]">{{ $row->title }}</td>
                                <td class="px-6 py-3 text-[#404040]">{{ $row->details ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
