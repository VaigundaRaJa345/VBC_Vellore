@extends('admin.layout')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-[#E88820] mb-1">Central Multi-Campus Control</p>
        <h1 class="text-3xl font-bold text-[#901820]">Super Admin Dashboard</h1>
        <p class="text-sm text-[#404040] mt-1">Manage every Velammal Bodhi Campus site from one panel, or click <strong>+</strong> to launch a new campus website.</p>
    </div>
    <button type="button" onclick="document.getElementById('add-campus-modal').classList.remove('hidden')"
            class="shrink-0 inline-flex items-center gap-2 rounded-sm bg-[#901820] hover:bg-[#6E1118] text-white px-5 py-3 text-xs font-bold uppercase tracking-wider shadow-md cursor-pointer transition">
        <span class="text-base leading-none">+</span>
        <span>Add New Campus</span>
    </button>
</div>

{{-- Network-Wide Analytics --}}
<div class="grid sm:grid-cols-3 gap-5 mb-8">
    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#E88820]">Network Live Users (5m)</p>
            <span class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse"></span>
        </div>
        <p class="text-3xl font-bold text-[#901820] mt-2">{{ $networkLiveUsers }}</p>
    </div>
    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#E88820]">Total Network Visits</p>
        <p class="text-3xl font-bold text-[#901820] mt-2">{{ number_format($networkVisits) }}</p>
    </div>
    <div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#E88820]">Total Network Enquiries</p>
        <p class="text-3xl font-bold text-[#901820] mt-2">{{ number_format($networkEnquiries) }}</p>
    </div>
</div>

{{-- Campus Grid --}}
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
    @foreach($campuses as $campus)
        @php $isSelected = (int) $selectedCampusId === (int) $campus->id; @endphp
        <div class="bg-white rounded-sm border {{ $isSelected ? 'border-[#E88820] ring-2 ring-[#E88820]/25' : 'border-[#F3E8E2]' }} p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-2 mb-2">
                    <div>
                        <h2 class="text-base font-bold text-[#901820] leading-snug">{{ $campus->name }}</h2>
                        @if($campus->city)
                            <p class="text-[11px] text-[#404040]">{{ $campus->city }}, {{ $campus->state }}</p>
                        @endif
                    </div>
                    <div class="flex flex-col items-end gap-1 shrink-0">
                        @if($campus->is_active)
                            <span class="px-2 py-0.5 rounded-full bg-green-100 text-green-800 text-[10px] font-bold uppercase">ON · Live</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full bg-gray-200 text-gray-700 text-[10px] font-bold uppercase">OFF</span>
                        @endif
                        @if($isSelected)
                            <span class="px-2 py-0.5 rounded-full bg-[#E88820] text-white text-[10px] font-bold uppercase">Selected</span>
                        @endif
                    </div>
                </div>
                @if($campus->domain)
                    <p class="text-xs text-[#404040] mb-3">{{ $campus->domain }}</p>
                @endif

                <div class="grid grid-cols-3 gap-2 text-center bg-[#FFF8F1] rounded-sm p-3 mb-3 border border-[#F3E8E2]">
                    <div>
                        <p class="text-base font-bold text-[#901820]">{{ $campus->live_users }}</p>
                        <p class="text-[10px] uppercase tracking-wider text-[#404040]">Live</p>
                    </div>
                    <div>
                        <p class="text-base font-bold text-[#901820]">{{ $campus->visits_count }}</p>
                        <p class="text-[10px] uppercase tracking-wider text-[#404040]">Visits</p>
                    </div>
                    <div>
                        <p class="text-base font-bold text-[#901820]">{{ $campus->enquiries_count }}</p>
                        <p class="text-[10px] uppercase tracking-wider text-[#404040]">Enquiries</p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 text-center bg-white rounded-sm p-2 mb-4 border border-[#F3E8E2] text-xs">
                    <div><strong class="text-[#901820]">{{ $campus->achievements_count }}</strong> Achiev.</div>
                    <div><strong class="text-[#901820]">{{ $campus->disclosures_count }}</strong> Docs</div>
                    <div><strong class="text-[#901820]">{{ $campus->gallery_count }}</strong> Gallery</div>
                </div>
            </div>

            <div class="space-y-2">
                <div class="grid grid-cols-2 gap-2">
                    <form action="{{ route('admin.super.switch') }}" method="POST">
                        @csrf
                        <input type="hidden" name="campus_id" value="{{ $campus->id }}">
                        <button type="submit"
                                class="w-full rounded-sm {{ $isSelected ? 'bg-[#901820] hover:bg-[#6E1118]' : 'bg-[#E88820] hover:bg-[#D17615]' }} text-white py-2 text-[11px] font-semibold uppercase tracking-wider cursor-pointer transition">
                            Manage →
                        </button>
                    </form>
                    <form action="{{ route('admin.super.campuses.toggle', $campus) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-sm border {{ $campus->is_active ? 'border-red-300 text-red-700 hover:bg-red-50' : 'border-green-300 text-green-800 hover:bg-green-50' }} py-2 text-[11px] font-semibold uppercase tracking-wider cursor-pointer transition">
                            {{ $campus->is_active ? 'Turn OFF' : 'Turn ON' }}
                        </button>
                    </form>
                </div>
                <a href="{{ url('/?campus=' . $campus->slug) }}" target="_blank"
                   class="block text-center text-[11px] font-semibold text-[#901820] hover:text-[#E88820] transition">
                    Preview Campus Site ↗
                </a>
            </div>
        </div>
    @endforeach
</div>

{{-- Top Network Locations --}}
<div class="bg-white rounded-sm border border-[#F3E8E2] overflow-hidden shadow-sm mb-10 max-w-3xl">
    <div class="bg-[#901820] text-white px-5 py-3 text-sm font-semibold">Visitor Locations Across Network</div>
    <div class="divide-y divide-[#F3E8E2] text-sm">
        @forelse($topLocations as $loc)
            <div class="px-5 py-3 flex items-center justify-between">
                <span class="font-medium text-[#333333]">{{ $loc->city ?: 'Unknown' }}, {{ $loc->country ?: 'Unknown' }}</span>
                <span class="font-bold text-[#901820]">{{ number_format($loc->visits) }} visits</span>
            </div>
        @empty
            <div class="px-5 py-4 text-xs text-[#404040]">No visitor location data recorded yet.</div>
        @endforelse
    </div>
</div>

{{-- Add New Campus --}}
<div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm max-w-3xl">
    <h2 class="text-xl font-bold text-[#901820] mb-4">Connect / Add New VBC Campus</h2>
    <form action="{{ route('admin.super.campuses.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Campus Name *</label>
                <input type="text" name="name" required placeholder="e.g. Velammal Bodhi Campus – Madurai" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Slug (optional)</label>
                <input type="text" name="slug" placeholder="e.g. madurai" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Website Domain</label>
                <input type="url" name="domain" placeholder="https://vbcmadurai.com" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Zoho CRM Picklist Value</label>
                <input type="text" name="preferred_campus_value" placeholder="e.g. VBC - Madurai" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>
        </div>
        <button type="submit" class="rounded-sm bg-[#901820] hover:bg-[#6E1118] text-white px-6 py-2.5 text-xs font-semibold uppercase tracking-wider cursor-pointer">
            Add Campus &amp; Switch
        </button>
    </form>
</div>

{{-- Campus Admin Accounts --}}
<div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm max-w-4xl mt-8">
    <h2 class="text-xl font-bold text-[#901820] mb-1">Campus Website Admin Logins</h2>
    <p class="text-xs text-[#404040] mb-4">Create login credentials for each campus's Website Admin. They can only edit their assigned campus.</p>

    <form action="{{ route('admin.super.admins.store') }}" method="POST" class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3 mb-6">
        @csrf
        <input type="text" name="name" required placeholder="Admin Name" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
        <input type="email" name="email" required placeholder="campus@velammal.com" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
        <input type="password" name="password" required minlength="6" placeholder="Password (min 6)" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
        <select name="campus_id" required class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
            @foreach($campuses as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-4 py-2 text-xs font-semibold uppercase tracking-wider cursor-pointer">
            Create Admin
        </button>
    </form>

    <div class="overflow-x-auto border-t border-[#F3E8E2]">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#FFF8F1] uppercase tracking-wider text-[#901820]">
                <tr>
                    <th class="px-3 py-2.5">Campus</th>
                    <th class="px-3 py-2.5">Admin Name</th>
                    <th class="px-3 py-2.5">User ID (Email)</th>
                    <th class="px-3 py-2.5">Password</th>
                    <th class="px-3 py-2.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3E8E2]">
                @foreach($campusAdmins as $adminUser)
                    <tr>
                        <td class="px-3 py-2.5 font-semibold text-[#901820]">{{ $adminUser->campus?->name ?? 'Unassigned' }}</td>
                        <td class="px-3 py-2.5">{{ $adminUser->name }}</td>
                        <td class="px-3 py-2.5 font-mono">{{ $adminUser->email }}</td>
                        <td class="px-3 py-2.5 font-mono">
                            @if($adminUser->admin_password_encrypted)
                                <span data-pw-mask>{{ str_repeat('•', 10) }}</span>
                                <span data-pw-plain class="hidden">{{ $adminUser->admin_password_encrypted }}</span>
                                <button type="button" onclick="const td=this.parentElement; td.querySelector('[data-pw-mask]').classList.toggle('hidden'); td.querySelector('[data-pw-plain]').classList.toggle('hidden'); this.textContent = this.textContent === 'Show' ? 'Hide' : 'Show';"
                                        class="ml-2 text-[10px] font-sans font-bold uppercase text-[#E88820] hover:underline cursor-pointer">Show</button>
                            @else
                                <span class="text-[#404040]/60">—</span>
                            @endif
                        </td>
                        <td class="px-3 py-2.5 text-right">
                            <form action="{{ route('admin.super.admins.destroy', $adminUser) }}" method="POST" onsubmit="return confirm('Remove this campus admin?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-700 font-semibold hover:underline cursor-pointer">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Send Custom Message to Individual Campus Admin & Monday Blog Reminders --}}
<div class="bg-white rounded-sm border border-[#F3E8E2] p-6 shadow-sm max-w-4xl mt-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <div>
            <h2 class="text-xl font-bold text-[#901820]">Send Custom Message to Campus Admin</h2>
            <p class="text-xs text-[#404040]">Deliver announcements or instructions directly to any individual campus admin dashboard.</p>
        </div>
        <form action="{{ route('admin.super.monday-reminders') }}" method="POST">
            @csrf
            <button type="submit" class="rounded-sm border border-[#901820] text-[#901820] hover:bg-[#901820] hover:text-white px-4 py-2 text-xs font-semibold uppercase tracking-wider cursor-pointer transition">
                Send Monday Blog Reminders Now
            </button>
        </form>
    </div>

    <form action="{{ route('admin.super.messages.store') }}" method="POST" class="space-y-3 mb-6">
        @csrf
        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold uppercase mb-1">Target Campus *</label>
                <select name="campus_id" required class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
                    @foreach($campuses as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase mb-1">Subject *</label>
                <input type="text" name="subject" required placeholder="e.g. Upload Annual Day Photos" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase mb-1">Message *</label>
            <textarea name="message" rows="2" required placeholder="Write instructions for this campus site admin..." class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs"></textarea>
        </div>
        <button type="submit" class="rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white px-6 py-2.5 text-xs font-semibold uppercase tracking-wider cursor-pointer">
            Send Message →
        </button>
    </form>

    @if($sentMessages->isNotEmpty())
        <div class="border-t border-[#F3E8E2] pt-4 space-y-2 text-xs">
            <p class="font-bold uppercase tracking-wider text-[#901820]">Recent Sent Messages / Reminders</p>
            @foreach($sentMessages as $m)
                <div class="flex flex-wrap items-center justify-between gap-2 bg-[#FFF8F1] px-3 py-2 rounded-sm border border-[#F3E8E2]">
                    <div>
                        <strong class="text-[#901820]">{{ $m->campus?->name }}</strong>:
                        <span class="font-semibold">{{ $m->subject }}</span>
                        <span class="text-[#404040]">— {{ $m->message }}</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $m->is_read ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-900' }}">
                        {{ $m->is_read ? 'Read' : 'Unread' }}
                    </span>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Activity Logs Across All Campuses --}}
<div class="bg-white rounded-sm border border-[#F3E8E2] overflow-hidden shadow-sm mt-8">
    <div class="bg-[#901820] text-white px-5 py-3 text-sm font-semibold">Recent Campus Admin Activity Logs</div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#FFF8F1] uppercase tracking-wider text-[#901820]">
                <tr>
                    <th class="px-4 py-2.5">User</th>
                    <th class="px-4 py-2.5">Campus</th>
                    <th class="px-4 py-2.5">Action</th>
                    <th class="px-4 py-2.5">Details</th>
                    <th class="px-4 py-2.5">IP</th>
                    <th class="px-4 py-2.5">When</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3E8E2]">
                @forelse($activityLogs as $log)
                    <tr>
                        <td class="px-4 py-2.5 font-semibold">{{ $log->user?->email ?? 'System' }}</td>
                        <td class="px-4 py-2.5 text-[#901820]">{{ $log->campus?->name ?? 'Network' }}</td>
                        <td class="px-4 py-2.5 font-medium">{{ $log->action }}</td>
                        <td class="px-4 py-2.5 text-[#404040]">{{ $log->details }}</td>
                        <td class="px-4 py-2.5 font-mono text-[#404040]">{{ $log->ip_address }}</td>
                        <td class="px-4 py-2.5 text-[#404040]">{{ $log->created_at->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-4 text-center text-[#404040]">No activity logs recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- + Add New Campus Wizard Modal --}}
<div id="add-campus-modal" class="hidden fixed inset-0 z-50 bg-black/65 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="relative w-full max-w-2xl bg-white rounded-sm shadow-2xl border border-[#F3E8E2] p-6 md:p-8 my-auto">
        <button type="button" onclick="document.getElementById('add-campus-modal').classList.add('hidden')"
                class="absolute top-3 right-3 w-8 h-8 rounded-full bg-[#901820] text-white font-bold flex items-center justify-center cursor-pointer">&times;</button>

        <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#E88820] mb-1">Auto-Clone Full Site</p>
        <h2 class="text-2xl font-bold text-[#901820] mb-4">Launch New Campus Website</h2>

        <form action="{{ route('admin.super.campuses.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase mb-1">Campus Name *</label>
                    <input type="text" name="name" required placeholder="Velammal Bodhi Campus – Madurai" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase mb-1">Custom Domain *</label>
                    <input type="text" name="domain" required placeholder="vbcmadurai.com" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase mb-1">City / Locality (for SEO) *</label>
                    <input type="text" name="city" required placeholder="e.g. Madurai" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase mb-1">State *</label>
                    <input type="text" name="state" required value="Tamil Nadu" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase mb-1">Slug (optional)</label>
                    <input type="text" name="slug" placeholder="madurai" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase mb-1">Zoho Preferred Campus</label>
                    <input type="text" name="preferred_campus_value" placeholder="VBC - Madurai" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase mb-1">Campus Address</label>
                <input type="text" name="address" placeholder="Full campus address with pin code" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase mb-1">Phone</label>
                    <input type="text" name="phone" placeholder="+91 98765 43210" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase mb-1">Campus Email</label>
                    <input type="email" name="email" placeholder="madurai@velammalbodhicampus.com" class="w-full rounded-sm border border-[#F3E8E2] px-3 py-2 text-sm">
                </div>
            </div>

            <div class="pt-3 border-t border-[#F3E8E2]">
                <p class="text-xs font-bold uppercase tracking-wider text-[#901820] mb-2">Campus Website Admin Login (Optional)</p>
                <div class="grid sm:grid-cols-3 gap-3">
                    <input type="text" name="admin_name" placeholder="Admin Name" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
                    <input type="email" name="admin_email" placeholder="admin@vbcmadurai.com" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
                    <input type="password" name="admin_password" minlength="6" placeholder="Password (min 6)" class="rounded-sm border border-[#F3E8E2] px-3 py-2 text-xs">
                </div>
            </div>

            <button type="submit" class="w-full rounded-sm bg-[#E88820] hover:bg-[#D17615] text-white py-3 text-xs font-bold uppercase tracking-widest cursor-pointer">
                Create &amp; Clone Full Campus Website →
            </button>
        </form>
    </div>
</div>
@endsection
