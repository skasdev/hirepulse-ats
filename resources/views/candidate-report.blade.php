<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidate Report — {{ $candidate->full_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 p-6 md:p-10 antialiased">
    <div class="max-w-3xl mx-auto bg-white border border-slate-200 rounded-2xl p-8 shadow-sm space-y-6">
        <div class="flex justify-between items-start border-b border-slate-200 pb-5">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">HirePulse ATS • Candidate Summary</p>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $candidate->full_name }}</h1>
                <p class="text-xs text-slate-500 mt-0.5">{{ $candidate->jobOpening?->title ?? 'Open Role' }} • Source: {{ $candidate->source }}</p>
            </div>
            <div class="text-right space-y-2">
                <span class="inline-block bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs font-bold px-3 py-1 rounded-full">
                    {{ $candidate->stage }}
                </span>
                <div class="no-print flex gap-2 justify-end">
                    <button onclick="window.print()" class="bg-slate-900 text-white text-xs font-semibold px-3.5 py-1.5 rounded-lg cursor-pointer">
                        Print / Save PDF
                    </button>
                    <a href="/dashboard" class="bg-slate-100 text-slate-700 text-xs font-semibold px-3.5 py-1.5 rounded-lg">
                        ← Back
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200/80">
            <div>
                <p class="text-slate-400 font-semibold">Phone</p>
                <p class="font-bold text-slate-800 mt-0.5">{{ $candidate->phone }}</p>
            </div>
            <div>
                <p class="text-slate-400 font-semibold">Email</p>
                <p class="font-bold text-slate-800 mt-0.5 break-all">{{ $candidate->email ?: '—' }}</p>
            </div>
            <div>
                <p class="text-slate-400 font-semibold">Assigned To</p>
                <p class="font-bold text-slate-800 mt-0.5">{{ $candidate->assigned_to ?: 'Unassigned' }}</p>
            </div>
            <div>
                <p class="text-slate-400 font-semibold">Next Follow-Up</p>
                <p class="font-bold text-slate-800 mt-0.5">{{ $candidate->next_follow_up ? \Carbon\Carbon::parse($candidate->next_follow_up)->format('d M Y') : '—' }}</p>
            </div>
        </div>

        @if($candidate->summary_notes)
            <div class="text-xs">
                <h2 class="font-bold uppercase tracking-wider text-slate-500 mb-1.5">HR Summary Notes</h2>
                <p class="text-slate-700 bg-slate-50 border border-slate-200 rounded-xl p-3.5 leading-relaxed">{{ $candidate->summary_notes }}</p>
            </div>
        @endif

        <div>
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">
                Complete Follow-Up History ({{ $candidate->followUpLogs->count() }})
            </h2>
            <div class="space-y-3">
                @forelse($candidate->followUpLogs as $log)
                    <div class="border border-slate-200 rounded-xl p-3.5 text-xs">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-900">{{ $log->channel }} • {{ $log->outcome }}</span>
                            <span class="text-slate-400">{{ $log->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                        <p class="text-slate-600 mt-1">{{ $log->notes ?: 'No notes recorded.' }}</p>
                        <p class="text-[11px] text-slate-400 mt-1.5">Logged by: <strong class="text-slate-600">{{ $log->handled_by }}</strong></p>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic">No follow-up activities logged yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</body>
</html>