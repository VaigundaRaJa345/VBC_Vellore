<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel | Velammal Bodhi Campus – Vellore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FFF8F1] text-[#333333] font-sans antialiased">
<div class="min-h-screen flex flex-col md:flex-row">
    {{-- Sidebar --}}
    <aside class="w-full md:w-64 bg-[#6E1118] text-white shrink-0 flex flex-col justify-between">
        <div>
            <div class="p-5 border-b border-white/15 bg-white">
                <img src="{{ asset('images/vbc-logo.png') }}" alt="VBC" class="h-10 w-auto">
                <p class="text-[10px] font-bold uppercase tracking-widest text-[#901820] mt-2">
                    {{ auth()->user()->isSuperAdmin() ? 'VBC Super Admin' : 'VBC Campus Admin' }}
                </p>
            </div>

            @if(auth()->user()->isSuperAdmin())
                @php
                    $allCampuses = \App\Models\Campus::orderBy('name')->get();
                    $currentCampusId = session('admin_campus_id', \App\Models\Campus::where('slug', 'vellore')->value('id'));
                @endphp
                <div class="p-4 border-b border-white/15 bg-[#901820]/60">
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-[#E88820] mb-1.5">Active Campus</label>
                    <form action="{{ route('admin.super.switch') }}" method="POST">
                        @csrf
                        <select name="campus_id" onchange="this.form.submit()"
                                class="w-full rounded-sm bg-white text-[#333333] text-xs font-semibold px-2.5 py-2 focus:outline-none">
                            @foreach($allCampuses as $c)
                                <option value="{{ $c->id }}" {{ (int) $currentCampusId === (int) $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            @endif

            <nav class="p-4 space-y-1 text-sm">
                @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('admin.super.index') }}"
                       class="block px-4 py-2.5 rounded-sm font-semibold transition {{ request()->routeIs('admin.super.index') ? 'bg-[#E88820] text-white' : 'text-[#E88820] hover:bg-white/10' }}">
                        ★ Super Admin Hub
                    </a>
                    @php $pendingBlogsCount = \App\Models\BlogPost::where('status', 'pending')->count(); @endphp
                    <a href="{{ route('admin.super.blogs') }}"
                       class="flex items-center justify-between px-4 py-2.5 rounded-sm font-semibold transition {{ request()->routeIs('admin.super.blogs*') ? 'bg-[#E88820] text-white' : 'text-white/90 hover:bg-white/10' }}">
                        <span>Blog Approvals</span>
                        @if($pendingBlogsCount > 0)
                            <span class="px-2 py-0.5 rounded-full bg-red-600 text-white text-[10px] font-bold">{{ $pendingBlogsCount }}</span>
                        @endif
                    </a>
                @endif
                @php
                    $links = [
                        ['route' => 'admin.dashboard', 'label' => 'Dashboard & Analytics'],
                        ['route' => 'admin.home-builder', 'label' => 'Home & Branding'],
                        ['route' => 'admin.pages', 'label' => 'Pages & Modules'],
                        ['route' => 'admin.blog', 'label' => 'Weekly Blog'],
                        ['route' => 'admin.achievements', 'label' => 'Achievements'],
                        ['route' => 'admin.disclosure', 'label' => 'Mandatory Disclosure'],
                        ['route' => 'admin.gallery', 'label' => 'Gallery'],
                        ['route' => 'admin.footer', 'label' => 'Footer Content'],
                        ['route' => 'admin.popups', 'label' => 'Events & Pop-ups'],
                    ];
                @endphp
                @foreach($links as $link)
                    <a href="{{ route($link['route']) }}"
                       class="block px-4 py-2.5 rounded-sm font-medium transition {{ request()->routeIs($link['route']) ? 'bg-[#E88820] text-white' : 'text-white/85 hover:bg-white/10' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="p-4 border-t border-white/15 space-y-2 text-xs">
            <a href="{{ route('home') }}" target="_blank" class="block text-center rounded-sm border border-white/30 py-2 hover:bg-white/10 transition">
                View Live Website ↗
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full rounded-sm bg-[#901820] hover:bg-black/30 py-2 font-semibold cursor-pointer">
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    @php
        $notifCampusId = auth()->user()->isSuperAdmin()
            ? session('admin_campus_id', \App\Models\Campus::where('slug', 'vellore')->value('id'))
            : auth()->user()->campus_id;
        $navNotifications = $notifCampusId
            ? \App\Models\AdminMessage::where('campus_id', $notifCampusId)->where('is_read', false)->orderByDesc('id')->limit(10)->get()
            : collect();
    @endphp
    <div class="flex-1 flex flex-col">
        {{-- Top Admin Bar with Notification Bell --}}
        <div class="bg-white border-b border-[#F3E8E2] px-6 py-3 flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#901820]">
                {{ auth()->user()->name }} ({{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Campus Admin' }})
            </span>

            <div class="relative">
                <button type="button" onclick="document.getElementById('admin-notif-dropdown').classList.toggle('hidden')"
                        aria-label="Admin Notifications"
                        class="relative p-2 rounded-full hover:bg-[#FFF8F1] text-[#901820] cursor-pointer transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @if($navNotifications->count() > 0)
                        <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#DC2626] text-white text-[10px] font-bold flex items-center justify-center">
                            {{ $navNotifications->count() }}
                        </span>
                    @endif
                </button>

                <div id="admin-notif-dropdown" class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-sm border border-[#F3E8E2] shadow-xl z-50 overflow-hidden">
                    <div class="bg-[#901820] text-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider flex justify-between">
                        <span>Notifications</span>
                        <span>{{ $navNotifications->count() }} Unread</span>
                    </div>
                    <div class="max-h-80 overflow-y-auto divide-y divide-[#F3E8E2]">
                        @forelse($navNotifications as $n)
                            <div class="p-3.5 text-xs">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <strong class="text-[#901820]">{{ $n->subject }}</strong>
                                    <span class="text-[10px] text-[#404040]">{{ $n->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-[#333333] mb-2">{{ $n->message }}</p>
                                <form action="{{ route('admin.messages.read', $n) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-[11px] font-semibold text-[#E88820] hover:underline cursor-pointer">Mark as Read ✓</button>
                                </form>
                            </div>
                        @empty
                            <div class="p-4 text-center text-xs text-[#404040]">No unread notifications.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <main class="flex-1 p-6 md:p-10 max-w-6xl">
        @if(session('status'))
            <div class="mb-6 rounded-sm bg-green-50 border border-green-300 text-green-900 px-4 py-3 text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-sm bg-red-50 border border-red-300 text-red-900 px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
        </main>
    </div>
</div>
</body>
</html>
