<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Dashboard — HirePulse ATS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen p-5 md:p-8 antialiased">
    @php
        $stages = ['Applied', 'Screening', 'Interview 1', 'Interview 2', 'Offer Sent', 'Hired', 'KIV', 'Rejected'];
        $today = now()->toDateString();
        $activeFilter = request('filter');
    @endphp

    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Top Bar -->
        <header class="flex flex-wrap justify-between items-center gap-4 pb-4 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-indigo-600 text-white font-extrabold flex items-center justify-center shadow-lg shadow-indigo-600/20">H</div>
                <div>
                    <h1 class="text-xl font-bold leading-none">HirePulse <span class="text-indigo-400">ATS</span></h1>
                    <p class="text-xs text-slate-400 mt-1">Recruitment Analytics &amp; Pipeline</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" onclick="openCmdPalette()"
                    class="text-xs text-slate-400 hover:text-white bg-slate-900 hover:bg-slate-800 border border-slate-700 px-3.5 py-2 rounded-xl transition flex items-center gap-2 cursor-pointer">
                    <span>Quick Search...</span>
                    <kbd class="text-[10px] bg-slate-800 border border-slate-600 px-1.5 py-0.5 rounded font-mono text-slate-300">Ctrl K</kbd>
                </button>
                <button type="button" onclick="openAddCandidateModal()"
                    class="text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-xl transition cursor-pointer shadow-sm">
                    + Add Candidate
                </button>
                <a href="/apply" target="_blank" class="text-xs font-semibold bg-slate-900 hover:bg-slate-800 border border-slate-700 px-3.5 py-2 rounded-xl transition">
                    Public /apply ↗
                </a>
                <form action="/hr/lock" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-semibold bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 border border-rose-500/30 px-3.5 py-2 rounded-xl transition cursor-pointer">
                        Lock
                    </button>
                </form>
            </div>
        </header>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 px-4 py-3 rounded-xl text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-500/10 border border-rose-500/40 text-rose-300 px-4 py-3 rounded-xl text-xs">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Clickable KPI Cards -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
            <a href="/dashboard" class="bg-slate-900 border {{ !$stageFilter && !$activeFilter ? 'border-indigo-500/60' : 'border-slate-800 hover:border-slate-700' }} rounded-2xl p-4 transition block">
                <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Total Candidates</p>
                <p class="text-2xl font-extrabold text-white mt-1">{{ $stats['total'] }}</p>
            </a>
            <a href="/dashboard?stage=Applied" class="bg-slate-900 border {{ $stageFilter === 'Applied' ? 'border-sky-500/60' : 'border-slate-800 hover:border-slate-700' }} rounded-2xl p-4 transition block">
                <p class="text-[11px] uppercase tracking-wider text-sky-400 font-semibold">New Applied</p>
                <p class="text-2xl font-extrabold text-sky-300 mt-1">{{ $stats['applied'] }}</p>
            </a>
            <a href="/dashboard?stage=Interview+1" class="bg-slate-900 border {{ $stageFilter === 'Interview 1' ? 'border-indigo-500/60' : 'border-slate-800 hover:border-slate-700' }} rounded-2xl p-4 transition block">
                <p class="text-[11px] uppercase tracking-wider text-indigo-400 font-semibold">In Interview</p>
                <p class="text-2xl font-extrabold text-indigo-300 mt-1">{{ $stats['interview'] }}</p>
            </a>
            <a href="/dashboard?stage=Hired" class="bg-slate-900 border {{ $stageFilter === 'Hired' ? 'border-emerald-500/60' : 'border-slate-800 hover:border-slate-700' }} rounded-2xl p-4 transition block">
                <p class="text-[11px] uppercase tracking-wider text-emerald-400 font-semibold">Hired</p>
                <p class="text-2xl font-extrabold text-emerald-300 mt-1">{{ $stats['hired'] }}</p>
            </a>
            <a href="/dashboard?filter=due" class="bg-slate-900 border {{ $activeFilter === 'due' || $stats['due_today'] > 0 ? 'border-rose-500/60 bg-rose-950/20' : 'border-slate-800 hover:border-slate-700' }} rounded-2xl p-4 col-span-2 md:col-span-1 transition block">
                <p class="text-[11px] uppercase tracking-wider text-rose-400 font-semibold">Follow-Up Due</p>
                <p class="text-2xl font-extrabold text-rose-300 mt-1">{{ $stats['due_today'] }}</p>
            </a>
        </div>

        <!-- Bento Analytics Row (Mo CRM Style) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <!-- Pipeline Funnel Chart -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-300">Pipeline Breakdown</h2>
                    <span class="text-[10px] text-slate-500">Live counts</span>
                </div>
                <div class="h-44">
                    <canvas id="pipelineChart"></canvas>
                </div>
            </div>

            <!-- Applicants by Source Donut -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-300">Applicants by Source</h2>
                    <span class="text-[10px] text-slate-500">Channel mix</span>
                </div>
                <div class="h-44 flex items-center justify-center">
                    <canvas id="sourceChart"></canvas>
                </div>
            </div>

            <!-- Actionable Today's Follow-Ups Widget -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 flex flex-col">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-rose-400">Due &amp; Overdue Follow-Ups</h2>
                    <a href="/dashboard?filter=due" class="text-[10px] text-indigo-400 hover:underline font-semibold">View all →</a>
                </div>
                <div class="space-y-2.5 flex-1">
                    @forelse($dueList as $due)
                        <div class="flex items-center justify-between bg-slate-950/70 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs">
                            <div class="min-w-0">
                                <a href="/candidates/{{ $due->id }}/report" class="font-bold text-white hover:text-indigo-400 truncate block">{{ $due->full_name }}</a>
                                <p class="text-[10px] text-slate-400 truncate">{{ $due->jobOpening?->title ?? 'Open Role' }} • Due {{ \Carbon\Carbon::parse($due->next_follow_up)->format('d M') }}</p>
                            </div>
                            <button type="button" onclick="openLogModal({{ $due->id }}, '{{ addslashes($due->full_name) }}')"
                                class="shrink-0 ml-2 bg-indigo-600/20 hover:bg-indigo-600 text-indigo-300 hover:text-white border border-indigo-500/30 font-semibold px-2.5 py-1 rounded-lg text-[11px] transition cursor-pointer">
                                Log
                            </button>
                        </div>
                    @empty
                        <div class="h-full flex items-center justify-center text-center text-xs text-slate-500 py-8">
                            All caught up! No overdue callbacks right now.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Filters & Search -->
        <form method="GET" action="/dashboard" class="flex flex-wrap gap-3 items-center bg-slate-900 border border-slate-800 rounded-2xl p-4">
            <input type="text" name="q" value="{{ $search }}" placeholder="Search name, phone, or email..."
                class="flex-1 min-w-[200px] bg-slate-950 border border-slate-700 rounded-xl px-4 py-2 text-xs focus:outline-none focus:border-indigo-500">

            <select name="stage" onchange="this.form.submit()"
                class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2 text-xs focus:outline-none focus:border-indigo-500">
                <option value="">All Pipeline Stages</option>
                @foreach($stages as $st)
                    <option value="{{ $st }}" {{ $stageFilter === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>

            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold px-4 py-2 rounded-xl transition cursor-pointer">
                Filter
            </button>

            @if($stageFilter || $search || $activeFilter)
                <a href="/dashboard" class="text-xs text-slate-400 hover:text-white px-2">Reset</a>
            @endif
        </form>

        <!-- Candidate Pipeline Table -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-800/70 text-slate-400 uppercase text-[11px]">
                    <tr>
                        <th class="p-4">Candidate</th>
                        <th class="p-4">Position &amp; Source</th>
                        <th class="p-4">Stage</th>
                        <th class="p-4">Next Follow-Up</th>
                        <th class="p-4">Last Activity</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($candidates as $candidate)
                        @php
                            $lastLog = $candidate->followUpLogs->first();
                            $isOverdue = $candidate->next_follow_up && $candidate->next_follow_up <= $today && !in_array($candidate->stage, ['Hired', 'Rejected']);
                            $waPhone = '60' . ltrim(preg_replace('/[^0-9]/', '', $candidate->phone), '0');
                            $jobTitle = $candidate->jobOpening?->title ?? 'Open Role';
                            $waText = urlencode("Hi {$candidate->full_name}, this is the HR team regarding your application for {$jobTitle}. Are you free for a quick chat?");
                        @endphp
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="p-4">
                                <a href="/candidates/{{ $candidate->id }}/report" class="font-bold text-white hover:text-indigo-400 text-sm transition">
                                    {{ $candidate->full_name }}
                                </a>
                                <div class="text-slate-400 mt-0.5">{{ $candidate->phone }}</div>
                                @if($candidate->assigned_to)
                                    <div class="text-[10px] text-slate-500 mt-0.5">Owner: {{ $candidate->assigned_to }}</div>
                                @endif
                                @if($candidate->resume_path)
                                    <a href="{{ asset('storage/' . $candidate->resume_path) }}" target="_blank"
                                       class="inline-block mt-1 text-[11px] text-indigo-400 hover:underline font-semibold">
                                        View Resume ↗
                                    </a>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="font-semibold text-slate-200">{{ $jobTitle }}</div>
                                <span class="inline-block mt-1 bg-slate-800 border border-slate-700 text-slate-300 px-2 py-0.5 rounded-md text-[10px]">
                                    {{ $candidate->source }}
                                </span>
                            </td>
                            <td class="p-4">
                                <form action="/candidates/{{ $candidate->id }}/stage" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="stage" onchange="this.form.submit()"
                                        class="bg-slate-950 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-100 focus:border-indigo-500">
                                        @foreach($stages as $st)
                                            <option value="{{ $st }}" {{ $candidate->stage === $st ? 'selected' : '' }}>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="p-4">
                                @if($candidate->next_follow_up)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg font-semibold {{ $isOverdue ? 'bg-rose-500/20 text-rose-300 border border-rose-500/40' : 'bg-slate-800 text-slate-300' }}">
                                        {{ \Carbon\Carbon::parse($candidate->next_follow_up)->format('d M Y') }}
                                        @if($isOverdue) <span class="text-[10px] font-bold">DUE</span> @endif
                                    </span>
                                @else
                                    <span class="text-slate-500">—</span>
                                @endif
                            </td>
                            <td class="p-4 max-w-[200px]">
                                @if($lastLog)
                                    <div class="font-semibold text-slate-200">{{ $lastLog->channel }} • {{ $lastLog->outcome }}</div>
                                    <div class="text-slate-400 text-[11px] truncate">{{ $lastLog->notes ?: 'No notes' }}</div>
                                    <div class="text-slate-500 text-[10px] mt-0.5">
                                        By {{ $lastLog->handled_by }} ({{ $candidate->followUpLogs->count() }} {{ $candidate->followUpLogs->count() === 1 ? 'log' : 'logs' }})
                                    </div>
                                @else
                                    <span class="text-slate-500">No calls logged yet</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <button type="button"
                                        onclick="openLogModal({{ $candidate->id }}, '{{ addslashes($candidate->full_name) }}')"
                                        class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-2.5 py-1.5 rounded-lg transition cursor-pointer">
                                        + Log Call
                                    </button>
                                    <a href="https://wa.me/{{ $waPhone }}?text={{ $waText }}" target="_blank"
                                       class="bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-300 border border-emerald-500/30 font-semibold px-2.5 py-1.5 rounded-lg transition">
                                        WhatsApp ↗
                                    </a>
                                    <a href="/candidates/{{ $candidate->id }}/report"
                                       class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 font-semibold px-2.5 py-1.5 rounded-lg transition">
                                        Report
                                    </a>
                                    <form action="/candidates/{{ $candidate->id }}" method="POST" onsubmit="return confirm('Delete {{ addslashes($candidate->full_name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 border border-rose-500/20 font-semibold px-2.5 py-1.5 rounded-lg transition cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-10 text-center text-slate-500">
                                No candidates found. Click <strong>+ Add Candidate</strong> above or share your <a href="/apply" class="text-indigo-400 underline">/apply</a> link!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Job Openings Manager -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
            <h2 class="font-bold text-sm text-white">Manage Open Job Positions</h2>

            <form action="/jobs" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                @csrf
                <input type="text" name="title" placeholder="Job Title (e.g. Sales Executive)" required
                    class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:border-indigo-500">
                <input type="text" name="department" placeholder="Department (e.g. Sales / Admin)"
                    class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:border-indigo-500">
                <select name="employment_type" class="bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:border-indigo-500">
                    <option value="Full-Time">Full-Time</option>
                    <option value="Part-Time">Part-Time</option>
                    <option value="Internship">Internship</option>
                    <option value="Contract">Contract</option>
                </select>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl px-4 py-2.5 text-xs transition cursor-pointer">
                    + Publish Job
                </button>
            </form>

            <div class="divide-y divide-slate-800 border-t border-slate-800 pt-2">
                @forelse($jobs as $job)
                    <div class="py-3 flex justify-between items-center text-xs">
                        <div>
                            <span class="font-bold text-white">{{ $job->title }}</span>
                            <span class="text-slate-400 ml-2">({{ $job->department ?? 'General' }} • {{ $job->employment_type }})</span>
                        </div>
                        <form action="/jobs/{{ $job->id }}" method="POST" onsubmit="return confirm('Delete this job opening and its candidates?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-400 hover:text-rose-300 font-semibold cursor-pointer">Delete</button>
                        </form>
                    </div>
                @empty
                    <div class="py-4 text-center text-xs text-slate-500">No job openings yet. Add one above to activate the public /apply form and + Add Candidate modal.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Command Palette (Ctrl+K / Cmd+K) -->
    <div id="cmdPalette" class="hidden fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-start justify-center pt-24 p-4">
        <div class="w-full max-w-lg bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl overflow-hidden">
            <div class="flex items-center border-b border-slate-800 px-4">
                <input id="cmdInput" type="text" placeholder="Type candidate name, phone, or role..."
                    class="w-full bg-transparent py-3.5 text-sm text-white focus:outline-none">
                <button type="button" onclick="closeCmdPalette()" class="text-xs text-slate-400 hover:text-white px-2 cursor-pointer">ESC</button>
            </div>
            <div id="cmdResults" class="max-h-72 overflow-y-auto divide-y divide-slate-800/70 text-xs">
                @foreach($allCandidates as $c)
                    <a href="/candidates/{{ $c->id }}/report"
                       data-search="{{ strtolower($c->full_name . ' ' . $c->phone . ' ' . ($c->jobOpening?->title ?? '')) }}"
                       class="cmd-item flex items-center justify-between px-4 py-3 hover:bg-slate-800 transition">
                        <div>
                            <div class="font-bold text-white">{{ $c->full_name }}</div>
                            <div class="text-slate-400 text-[11px]">{{ $c->jobOpening?->title ?? 'Open Role' }} • {{ $c->phone }}</div>
                        </div>
                        <span class="bg-indigo-500/15 text-indigo-300 border border-indigo-500/30 px-2 py-0.5 rounded-md text-[10px] font-semibold">
                            {{ $c->stage }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- + Add Candidate Modal -->
    <div id="addCandidateModal" class="hidden fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-lg bg-slate-900 border border-slate-700 rounded-2xl p-6 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-base text-white">Add New Candidate</h3>
                    <p class="text-xs text-indigo-400 mt-0.5">Manually register a candidate from JobStreet, WhatsApp, or referral</p>
                </div>
                <button type="button" onclick="closeAddCandidateModal()" class="text-slate-400 hover:text-white text-xl cursor-pointer">×</button>
            </div>

            <form action="/candidates" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-400 mb-1">Full Name *</label>
                        <input type="text" name="full_name" required placeholder="e.g. Aina Sofea"
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1">Phone / WhatsApp *</label>
                        <input type="text" name="phone" required placeholder="e.g. 012-3456789"
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-400 mb-1">Email (Optional)</label>
                        <input type="email" name="email" placeholder="aina@email.com"
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1">Position *</label>
                        <select name="job_opening_id" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2.5">
                            @foreach($jobs as $job)
                                <option value="{{ $job->id }}">{{ $job->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-400 mb-1">Source</label>
                        <select name="source" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2.5">
                            @foreach(['JobStreet', 'Indeed', 'WOBB', 'FastJobs', 'Facebook', 'Threads / IG', 'Referral', 'Walk-In'] as $src)
                                <option value="{{ $src }}">{{ $src }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1">Initial Stage</label>
                        <select name="stage" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2.5">
                            @foreach($stages as $st)
                                <option value="{{ $st }}">{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-400 mb-1">Assigned Recruiter</label>
                        <input type="text" name="assigned_to" placeholder="e.g. Sarah / HR"
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1">Next Follow-Up Date</label>
                        <input type="date" name="next_follow_up"
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div>
                    <label class="block text-slate-400 mb-1">Upload Resume / CV (PDF, DOC, DOCX)</label>
                    <input type="file" name="resume" accept=".pdf,.doc,.docx"
                        class="w-full bg-slate-950 border border-dashed border-slate-700 rounded-xl px-3 py-2 text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:text-white file:text-xs file:font-semibold">
                </div>

                <div>
                    <label class="block text-slate-400 mb-1">Summary Notes</label>
                    <textarea name="summary_notes" rows="2" placeholder="Quick screening notes..."
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-indigo-500"></textarea>
                </div>

                <div class="flex gap-2 pt-1">
                    <button type="button" onclick="closeAddCandidateModal()" class="flex-1 bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold py-2.5 rounded-xl cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl cursor-pointer">
                        Save Candidate
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Follow-Up Log Modal -->
    <div id="logModal" class="hidden fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-md bg-slate-900 border border-slate-700 rounded-2xl p-6 space-y-4 shadow-2xl">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-base text-white">Log Follow-Up Activity</h3>
                    <p id="modalCandidateName" class="text-xs text-indigo-400 mt-0.5"></p>
                </div>
                <button type="button" onclick="closeLogModal()" class="text-slate-400 hover:text-white text-xl cursor-pointer">×</button>
            </div>

            <form id="logForm" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block text-slate-400 mb-1">Handled By (Staff Name) *</label>
                    <input type="text" name="handled_by" placeholder="e.g. Aina / HR" required
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-indigo-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-400 mb-1">Channel</label>
                        <select name="channel" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2.5">
                            <option value="Call">Call</option>
                            <option value="WhatsApp">WhatsApp</option>
                            <option value="Email">Email</option>
                            <option value="Interview">Interview</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1">Outcome *</label>
                        <select name="outcome" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2.5">
                            <option value="Answered">Answered</option>
                            <option value="No Answer">No Answer</option>
                            <option value="Callback Requested">Callback Requested</option>
                            <option value="Interview Scheduled">Interview Scheduled</option>
                            <option value="Not Interested">Not Interested</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-slate-400 mb-1">Next Follow-Up Date (Optional)</label>
                    <input type="date" name="next_follow_up_date"
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-slate-400 mb-1">Notes</label>
                    <textarea name="notes" rows="3" placeholder="e.g. Available for interview Tuesday 10 AM..."
                        class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-indigo-500"></textarea>
                </div>

                <div class="flex gap-2 pt-1">
                    <button type="button" onclick="closeLogModal()" class="flex-1 bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold py-2.5 rounded-xl cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl cursor-pointer">
                        Save Activity
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modals
        function openAddCandidateModal() {
            document.getElementById('addCandidateModal').classList.remove('hidden');
        }
        function closeAddCandidateModal() {
            document.getElementById('addCandidateModal').classList.add('hidden');
        }
        function openLogModal(candidateId, name) {
            document.getElementById('modalCandidateName').textContent = name;
            document.getElementById('logForm').action = '/candidates/' + candidateId + '/logs';
            document.getElementById('logModal').classList.remove('hidden');
        }
        function closeLogModal() {
            document.getElementById('logModal').classList.add('hidden');
        }

        // Command Palette (Ctrl+K / Cmd+K)
        const cmdPalette = document.getElementById('cmdPalette');
        const cmdInput = document.getElementById('cmdInput');
        const cmdItems = document.querySelectorAll('.cmd-item');

        function openCmdPalette() {
            cmdPalette.classList.remove('hidden');
            cmdInput.value = '';
            cmdItems.forEach(i => i.classList.remove('hidden'));
            setTimeout(() => cmdInput.focus(), 50);
        }
        function closeCmdPalette() {
            cmdPalette.classList.add('hidden');
        }
        cmdInput.addEventListener('input', () => {
            const q = cmdInput.value.toLowerCase();
            cmdItems.forEach(item => {
                item.classList.toggle('hidden', !item.dataset.search.includes(q));
            });
        });
        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                openCmdPalette();
            } else if (e.key === 'Escape') {
                closeCmdPalette();
                closeAddCandidateModal();
                closeLogModal();
            }
        });

        // Charts
        const stageLabels = @json($stageCounts->keys()->values());
        const stageData = @json($stageCounts->values());
        new Chart(document.getElementById('pipelineChart'), {
            type: 'bar',
            data: {
                labels: stageLabels,
                datasets: [{
                    data: stageData,
                    backgroundColor: '#6366f1',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: '#94a3b8', font: { size: 9 } }, grid: { display: false } },
                    y: { ticks: { color: '#94a3b8', stepSize: 1, font: { size: 10 } }, grid: { color: '#1e293b' } }
                }
            }
        });

        const sourceLabels = @json($sourceCounts->keys()->values());
        const sourceData = @json($sourceCounts->values());
        new Chart(document.getElementById('sourceChart'), {
            type: 'doughnut',
            data: {
                labels: sourceLabels.length ? sourceLabels : ['No Data'],
                datasets: [{
                    data: sourceData.length ? sourceData : [1],
                    backgroundColor: ['#6366f1', '#10b981', '#0ea5e9', '#f59e0b', '#f43f5e', '#8b5cf6'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { color: '#cbd5e1', font: { size: 10 }, boxWidth: 10 }
                    }
                }
            }
        });
    </script>
</body>
</html>