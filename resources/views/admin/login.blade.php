<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Velammal Bodhi Campus – Vellore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FFF8F1] min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-md bg-white rounded-sm border border-[#F3E8E2] shadow-xl p-8">
    <div class="text-center mb-6">
        <img src="{{ asset('images/vbc-logo.png') }}" alt="VBC Vellore" class="h-14 mx-auto mb-3">
        <h1 class="text-2xl font-bold text-[#901820]">VBC Vellore Admin</h1>
        <p class="text-xs text-[#404040] mt-1">Sign in to manage Achievements, Disclosures, Gallery, Footer &amp; Pop-ups</p>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-sm bg-red-50 border border-red-300 text-red-800 px-4 py-2.5 text-xs">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-[#333333] mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="vbcvellore@gmail.com"
                   class="w-full rounded-sm border border-[#F3E8E2] bg-[#FFF8F1]/60 px-3.5 py-2.5 text-sm focus:border-[#901820] focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-[#333333] mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full rounded-sm border border-[#F3E8E2] bg-[#FFF8F1]/60 px-3.5 py-2.5 text-sm focus:border-[#901820] focus:outline-none">
        </div>
        <button type="submit"
                class="w-full rounded-sm bg-[#901820] hover:bg-[#6E1118] text-white font-semibold uppercase tracking-widest text-xs py-3 cursor-pointer transition">
            Sign In →
        </button>
    </form>
</div>
</body>
</html>
