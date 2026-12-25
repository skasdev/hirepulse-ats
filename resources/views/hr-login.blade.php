<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Portal Login — HirePulse ATS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-5">
    <div class="w-full max-w-sm bg-slate-900 border border-slate-800 rounded-2xl p-7 shadow-2xl space-y-6">
        <div class="text-center space-y-1">
            <div class="h-11 w-11 rounded-xl bg-indigo-600 text-white font-extrabold text-lg flex items-center justify-center mx-auto mb-3">H</div>
            <h1 class="text-xl font-bold">HirePulse <span class="text-indigo-400">HR Portal</span></h1>
            <p class="text-xs text-slate-400">Enter your staff PIN to access candidate pipelines</p>
        </div>

        @if(session('error'))
            <div class="bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs px-4 py-2.5 rounded-xl text-center">
                {{ session('error') }}
            </div>
        @endif

        <form action="/hr/login" method="POST" class="space-y-4">
            @csrf
            <input type="password" name="pin" placeholder="Enter PIN (default: 2026)" autofocus required
                class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-center text-sm tracking-widest focus:outline-none focus:border-indigo-500">
            <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm py-3 rounded-xl transition cursor-pointer">
                Unlock Dashboard
            </button>
        </form>

        <div class="text-center">
            <a href="/apply" class="text-xs text-slate-400 hover:text-slate-200 transition">← Back to Public Application Form</a>
        </div>
    </div>
</body>
</html>