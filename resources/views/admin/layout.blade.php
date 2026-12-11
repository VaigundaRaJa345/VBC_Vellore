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
                       class="block px-4 py-2.5 rounded-sm font-semibold transition {{ request()->routeIs('admin.super.*') ? 'bg-[#E88820] text-white' : 'text-[#E88820] hover:bg-white/10' }}">
                        ★ Super Admin Hub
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
</body>
</html>
