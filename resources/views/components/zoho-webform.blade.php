@props([
    'heading' => 'Admissions Enquiry 2027–28',
    'subheading' => 'Fill in your details and our Vellore admissions counsellor will call you back.',
    'submitLabel' => 'Submit Enquiry →',
    'compact' => false,
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-sm border border-[#F3E8E2] shadow-lg ' . ($compact ? 'p-5' : 'p-6 md:p-8')]) }}>
    @if($heading)
        <div class="mb-5">
            <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-[#E88820] mb-1">Velammal Bodhi Campus – Vellore</p>
            <h3 class="font-serif text-2xl font-bold text-[#901820]">{{ $heading }}</h3>
            @if($subheading)
                <p class="text-sm text-[#404040] mt-1">{{ $subheading }}</p>
            @endif
        </div>
    @endif

    <form action="{{ config('zoho.webform_action_url') }}" method="POST" accept-charset="UTF-8" data-zoho-webform class="space-y-4">
        <input type="hidden" name="xnQsjsdp" value="{{ config('zoho.xnQsjsdp') }}">
        <input type="hidden" name="zc_gad" id="zc_gad" value="">
        <input type="hidden" name="xmIwtLD" value="{{ config('zoho.xmIwtLD') }}">
        <input type="hidden" name="actionType" value="{{ config('zoho.action_type') }}">
        <input type="hidden" name="returnURL" value="{{ url('/admissions?submitted=1') }}">
        {{-- Preferred Campus (LEADCF7) & Source Site Identification (LEADCF10 / Campaign Name) --}}
        <input type="hidden" name="LEADCF7" value="{{ \App\Models\SiteSetting::getValue('zoho_preferred_campus', config('zoho.preferred_campus')) }}">
        <input type="hidden" name="Lead Source" value="Website">
        <input type="hidden" name="LEADCF10" value="vbcvellore.com | {{ request()->path() === '/' ? 'home' : request()->path() }}">
        <input type="text" style="display:none;" name="aG9uZXlwb3Q" value="" tabindex="-1" autocomplete="off">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#333333] mb-1">
                    Student Name <span class="text-[#DC2626]">*</span>
                </label>
                <input type="text" name="Last Name" required maxlength="80" placeholder="e.g. Aarav Krishnan"
                    class="w-full rounded-sm border border-[#F3E8E2] bg-[#FFF8F1]/60 px-3.5 py-2.5 text-sm text-[#333333] focus:border-[#901820] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#333333] mb-1">
                    Parent / Guardian Name <span class="text-[#DC2626]">*</span>
                </label>
                <input type="text" name="LEADCF4" required maxlength="255" placeholder="Parent full name"
                    class="w-full rounded-sm border border-[#F3E8E2] bg-[#FFF8F1]/60 px-3.5 py-2.5 text-sm text-[#333333] focus:border-[#901820] focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#333333] mb-1">
                    Grade Applying For <span class="text-[#DC2626]">*</span>
                </label>
                <select name="LEADCF6" required
                    class="w-full rounded-sm border border-[#F3E8E2] bg-[#FFF8F1]/60 px-3.5 py-2.5 text-sm text-[#333333] focus:border-[#901820] focus:outline-none">
                    <option value="">Select Grade</option>
                    @foreach(['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'] as $grade)
                        <option value="{{ $grade }}">{{ $grade }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#333333] mb-1">
                    Mobile Number <span class="text-[#DC2626]">*</span>
                </label>
                <input type="tel" name="Mobile" required maxlength="30" placeholder="+91 98765 43210"
                    class="w-full rounded-sm border border-[#F3E8E2] bg-[#FFF8F1]/60 px-3.5 py-2.5 text-sm text-[#333333] focus:border-[#901820] focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-[#333333] mb-1">
                Email Address
            </label>
            <input type="email" name="Email" maxlength="100" placeholder="parent@example.com"
                class="w-full rounded-sm border border-[#F3E8E2] bg-[#FFF8F1]/60 px-3.5 py-2.5 text-sm text-[#333333] focus:border-[#901820] focus:outline-none">
        </div>

        <button type="submit"
            class="w-full rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white font-semibold uppercase tracking-[0.18em] text-xs py-3.5 px-6 transition shadow-sm cursor-pointer">
            {{ $submitLabel }}
        </button>
    </form>
</div>
