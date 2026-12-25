<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers — Apply Online | HirePulse ATS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen antialiased">

    <header class="bg-white border-b border-slate-200">
        <div class="max-w-3xl mx-auto px-5 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="h-8 w-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-extrabold text-sm">H</span>
                <span class="font-extrabold text-base tracking-tight">Hire<span class="text-indigo-600">Pulse</span></span>
            </div>
            <a href="/dashboard" class="text-xs font-semibold text-slate-600 hover:text-indigo-600 bg-slate-100 hover:bg-indigo-50 px-3.5 py-2 rounded-lg transition">
                HR Portal →
            </a>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-5 py-10 sm:py-14">
        <div class="text-center mb-8">
            <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-indigo-600 bg-indigo-50 border border-indigo-100 px-3 py-1 rounded-full">
                We're Hiring
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3">Submit Your Application</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-2 max-w-md mx-auto">
                Takes less than 60 seconds. Our recruitment team reviews every application directly.
            </p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl p-4 text-sm font-medium flex items-center gap-3">
                <span class="h-6 w-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs font-bold shrink-0">✓</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-900 rounded-2xl p-4 text-xs space-y-1">
                <p class="font-bold">Please fix the following:</p>
                <ul class="list-disc list-inside text-rose-700">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm">
            @if($jobs->isEmpty())
                <div class="text-center py-10 text-sm text-slate-500">
                    No open positions right now. Add job openings inside the <a href="/dashboard" class="text-indigo-600 font-semibold underline">HR Portal</a>.
                </div>
            @else
                <form action="/apply" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label for="job_opening_id" class="block text-xs font-bold text-slate-700 mb-1.5">Position Applying For *</label>
                        <select id="job_opening_id" name="job_opening_id" required
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 focus:bg-white px-4 py-3 text-sm font-medium focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/15 transition">
                            @foreach($jobs as $job)
                                <option value="{{ $job->id }}" {{ old('job_opening_id') == $job->id ? 'selected' : '' }}>
                                    {{ $job->title }} — {{ $job->department ?? 'General' }} ({{ $job->employment_type }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="full_name" class="block text-xs font-bold text-slate-700 mb-1.5">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" placeholder="e.g. Daniel Hakim" required
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 focus:bg-white px-4 py-3 text-sm focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/15 transition">
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold text-slate-700 mb-1.5">WhatsApp / Phone Number *</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="e.g. 012-3456789" required
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 focus:bg-white px-4 py-3 text-sm focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/15 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email Address (Optional)</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="e.g. daniel@email.com"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 focus:bg-white px-4 py-3 text-sm focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/15 transition">
                        </div>

                        <div>
                            <label for="source" class="block text-xs font-bold text-slate-700 mb-1.5">Where Did You Hear About Us? *</label>
                            <select id="source" name="source" required
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 focus:bg-white px-4 py-3 text-sm focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/15 transition">
                                @foreach(['JobStreet', 'Indeed', 'WOBB', 'FastJobs', 'Facebook', 'Threads / IG', 'Referral', 'Walk-In'] as $src)
                                    <option value="{{ $src }}" {{ old('source') === $src ? 'selected' : '' }}>{{ $src }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="resume" class="block text-xs font-bold text-slate-700 mb-1.5">Upload Resume / CV (PDF, DOC, DOCX — Max 5MB)</label>
                        <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx"
                            class="w-full rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-3 text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer">
                    </div>

                    <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm py-3.5 rounded-xl transition shadow-md shadow-indigo-600/20 cursor-pointer">
                        Submit Application →
                    </button>
                </form>
            @endif
        </div>
    </main>

</body>
</html>