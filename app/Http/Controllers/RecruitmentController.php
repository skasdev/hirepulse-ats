<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\FollowUpLog;
use App\Models\JobOpening;
use Illuminate\Http\Request;

class RecruitmentController extends Controller
{
    private string $adminPin = '2026';

    // Public job application portal (/apply)
    public function showApplyForm()
    {
        $jobs = JobOpening::where('is_open', true)->latest()->get();
        return view('apply', compact('jobs'));
    }

    // Save public candidate application
    public function submitApplication(Request $request)
    {
        $validated = $request->validate([
            'job_opening_id' => 'required|exists:job_openings,id',
            'full_name' => 'required|string|max:120',
            'email' => 'nullable|email|max:120',
            'phone' => 'required|string|max:30',
            'source' => 'required|string|max:50',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        }

        Candidate::create([
            'job_opening_id' => $validated['job_opening_id'],
            'full_name' => $validated['full_name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'],
            'source' => $validated['source'],
            'stage' => 'Applied',
            'resume_path' => $resumePath,
        ]);

        return redirect('/apply')->with('success', 'Application submitted! Our HR team will review your profile and reach out shortly.');
    }

// HR Dashboard (Protected by simple PIN gate)
    public function dashboard(Request $request)
    {
        if (!session('hr_unlocked')) {
            return view('hr-login');
        }

        $stageFilter = $request->query('stage');
        $filter = $request->query('filter');
        $search = $request->query('q');

        $candidates = Candidate::with(['jobOpening', 'followUpLogs'])
            ->when($stageFilter, fn ($q) => $q->where('stage', $stageFilter))
            ->when($filter === 'due', function ($q) {
                $q->whereDate('next_follow_up', '<=', now()->toDateString())
                  ->whereNotIn('stage', ['Hired', 'Rejected']);
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('full_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $allCandidates = Candidate::with('jobOpening')->get();
        $jobs = JobOpening::latest()->get();

        $stats = [
            'total' => $allCandidates->count(),
            'applied' => $allCandidates->where('stage', 'Applied')->count(),
            'interview' => $allCandidates->whereIn('stage', ['Interview 1', 'Interview 2'])->count(),
            'hired' => $allCandidates->where('stage', 'Hired')->count(),
            'due_today' => Candidate::whereDate('next_follow_up', '<=', now()->toDateString())
                ->whereNotIn('stage', ['Hired', 'Rejected'])
                ->count(),
        ];

        $sourceCounts = $allCandidates->groupBy('source')->map->count();
        $stageCounts = collect(['Applied', 'Screening', 'Interview 1', 'Interview 2', 'Offer Sent', 'Hired', 'KIV', 'Rejected'])
            ->mapWithKeys(fn ($st) => [$st => $allCandidates->where('stage', $st)->count()]);

        $dueList = Candidate::with('jobOpening')
            ->whereDate('next_follow_up', '<=', now()->toDateString())
            ->whereNotIn('stage', ['Hired', 'Rejected'])
            ->orderBy('next_follow_up')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'candidates',
            'allCandidates',
            'jobs',
            'stats',
            'sourceCounts',
            'stageCounts',
            'dueList',
            'stageFilter',
            'search'
        ));
    }

    // Verify HR PIN
    public function verifyPin(Request $request)
    {
        if ($request->input('pin') === $this->adminPin) {
            session(['hr_unlocked' => true]);
            return redirect('/dashboard');
        }

        return back()->with('error', 'Incorrect HR PIN.');
    }

    // Lock HR Dashboard
    public function lock()
    {
        session()->forget('hr_unlocked');
        return redirect('/dashboard');
    }

    // HR manually registers a candidate from the dashboard
    public function storeCandidate(Request $request)
    {
        abort_unless(session('hr_unlocked'), 403);

        $validated = $request->validate([
            'job_opening_id' => 'required|exists:job_openings,id',
            'full_name' => 'required|string|max:120',
            'email' => 'nullable|email|max:120',
            'phone' => 'required|string|max:30',
            'source' => 'required|string|max:50',
            'stage' => 'required|in:Applied,Screening,Interview 1,Interview 2,Offer Sent,Hired,KIV,Rejected',
            'assigned_to' => 'nullable|string|max:80',
            'next_follow_up' => 'nullable|date',
            'summary_notes' => 'nullable|string|max:1000',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        }

        Candidate::create([
            'job_opening_id' => $validated['job_opening_id'],
            'full_name' => $validated['full_name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'],
            'source' => $validated['source'],
            'stage' => $validated['stage'],
            'assigned_to' => $validated['assigned_to'] ?? null,
            'next_follow_up' => $validated['next_follow_up'] ?? null,
            'summary_notes' => $validated['summary_notes'] ?? null,
            'resume_path' => $resumePath,
        ]);

        return back()->with('success', "Candidate {$validated['full_name']} added successfully.");
    }

    // Update candidate pipeline stage
    public function updateStage(Request $request, Candidate $candidate)
    {
        abort_unless(session('hr_unlocked'), 403);

        $validated = $request->validate([
            'stage' => 'required|in:Applied,Screening,Interview 1,Interview 2,Offer Sent,Hired,KIV,Rejected',
        ]);

        $candidate->update(['stage' => $validated['stage']]);

        return back()->with('success', "Stage updated for {$candidate->full_name}.");
    }

    // Log a follow-up call / WhatsApp / interview note
    public function storeLog(Request $request, Candidate $candidate)
    {
        abort_unless(session('hr_unlocked'), 403);

        $validated = $request->validate([
            'handled_by' => 'required|string|max:80',
            'channel' => 'required|in:Call,WhatsApp,Email,Interview',
            'outcome' => 'required|string|max:80',
            'notes' => 'nullable|string|max:1000',
            'next_follow_up_date' => 'nullable|date',
        ]);

        FollowUpLog::create([
            'candidate_id' => $candidate->id,
            'handled_by' => $validated['handled_by'],
            'channel' => $validated['channel'],
            'outcome' => $validated['outcome'],
            'notes' => $validated['notes'] ?? null,
            'next_follow_up_date' => $validated['next_follow_up_date'] ?? null,
        ]);

        $candidate->update([
            'assigned_to' => $validated['handled_by'],
            'next_follow_up' => $validated['next_follow_up_date'] ?? $candidate->next_follow_up,
        ]);

        return back()->with('success', "Activity logged for {$candidate->full_name}.");
    }

    // Printable 1-page candidate recruitment report
    public function report(Candidate $candidate)
    {
        abort_unless(session('hr_unlocked'), 403);

        $candidate->load(['jobOpening', 'followUpLogs']);
        return view('candidate-report', compact('candidate'));
    }

    // Delete a candidate record
    public function destroyCandidate(Candidate $candidate)
    {
        abort_unless(session('hr_unlocked'), 403);

        $name = $candidate->full_name;
        $candidate->delete();

        return back()->with('success', "Candidate {$name} removed.");
    }

    // Add a new job opening
    public function storeJob(Request $request)
    {
        abort_unless(session('hr_unlocked'), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:120',
            'department' => 'nullable|string|max:80',
            'employment_type' => 'required|in:Full-Time,Part-Time,Internship,Contract',
        ]);

        JobOpening::create([
            'title' => $validated['title'],
            'department' => $validated['department'] ?? 'General',
            'employment_type' => $validated['employment_type'],
            'is_open' => true,
        ]);

        return back()->with('success', 'New job opening published.');
    }

    // Delete a job opening
    public function destroyJob(JobOpening $job)
    {
        abort_unless(session('hr_unlocked'), 403);

        $job->delete();

        return back()->with('success', 'Job opening removed.');
    }
}