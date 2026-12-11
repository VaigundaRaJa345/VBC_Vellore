<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $campus->name }} | Coming Soon</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FFF8F1] text-[#333333] min-h-screen flex items-center justify-center p-6">
    <div class="max-w-lg w-full bg-white rounded-sm border border-[#F3E8E2] shadow-xl p-8 text-center">
        <img src="{{ asset('images/vbc-logo.png') }}" alt="{{ $campus->name }}" class="h-14 mx-auto mb-5">
        <span class="inline-block px-3 py-1 rounded-full bg-[#901820]/10 text-[#901820] text-[11px] font-bold uppercase tracking-widest mb-3">
            Campus Website Offline
        </span>
        <h1 class="text-2xl font-bold text-[#901820] mb-2">{{ $campus->name }}</h1>
        <p class="text-sm text-[#404040] leading-relaxed mb-6">
            This campus website is currently turned off or being prepared for launch. Please check back soon.
        </p>
        <p class="text-xs text-[#404040]/70">
            Super Admin can turn this site <strong>ON</strong> anytime from <a href="{{ route('admin.login') }}" class="text-[#901820] underline font-semibold">Admin Panel</a>.
        </p>
    </div>
</body>
</html>
