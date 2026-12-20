<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with('user')->latest();
        if (Auth::user()->role !== 'officer') {
            $query->where(function ($q) {
                $q->where('user_id', Auth::id())->orWhereNull('user_id');
            });
        }
        if ($search = $request->string('q')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('issue_type', 'like', "%{$search}%");
            });
        }
        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }
        $reports = $query->paginate(12)->withQueryString();
        return view('reports.index', compact('reports'));
    }

    public function dashboard()
    {
        $stats = [
            'total' => Report::count(),
            'new' => Report::where('status', 'New')->count(),
            'in_process' => Report::where('status', 'In Process')->count(),
            'closed' => Report::where('status', 'Closed')->count(),
        ];
        $latest = Report::latest()->take(8)->get();
        $byIssue = Report::select('issue_type', DB::raw('count(*) as total'))
            ->groupBy('issue_type')->orderByDesc('total')->take(6)->get();
        return view('dashboard', compact('stats', 'latest', 'byIssue'));
    }

    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'zipcode' => ['nullable', 'string', 'max:20'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'issue_type' => ['required', 'string', 'max:100'],
            'priority' => ['required', 'in:Low,Medium,High,Critical'],
        ]);

        $validated['user_id'] = Auth::id();
        $validated['origin'] = 'Web';
        $validated['status'] = 'New';

        $related = null;
        if (! empty($validated['latitude']) && ! empty($validated['longitude'])) {
            $related = Report::where('status', '!=', 'Closed')
                ->where('issue_type', $validated['issue_type'])
                ->whereBetween('latitude', [$validated['latitude'] - 0.002, $validated['latitude'] + 0.002])
                ->whereBetween('longitude', [$validated['longitude'] - 0.002, $validated['longitude'] + 0.002])
                ->first();
        }
        $validated['related_report_id'] = $related?->id;

        $report = Report::create($validated);
        ReportUpdate::create([
            'report_id' => $report->id,
            'user_id' => Auth::id(),
            'status' => 'New',
            'note' => $related ? 'Laporan dibuat dan terdeteksi sebagai duplikat/dekat dengan laporan #' . $related->id . '.' : 'Laporan berhasil dibuat.',
        ]);

        return redirect()->route('reports.show', $report)
            ->with('success', $related ? 'Laporan dibuat dan ditautkan sebagai laporan berdekatan.' : 'Laporan berhasil dikirim.');
    }

    public function show(Report $report)
    {
        $this->authorizeView($report);
        $report->load(['updates.user', 'relatedReport']);
        return view('reports.show', compact('report'));
    }

    public function edit(Report $report)
    {
        $this->authorizeView($report);
        if (Auth::user()->role !== 'officer' && ($report->status !== 'New' || $report->user_id !== Auth::id())) {
            abort(403, 'Laporan yang sudah diproses tidak dapat diedit warga.');
        }
        return view('reports.edit', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        $this->authorizeView($report);
        $rules = [
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'zipcode' => ['nullable', 'string', 'max:20'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'issue_type' => ['required', 'string', 'max:100'],
            'priority' => ['required', 'in:Low,Medium,High,Critical'],
        ];
        $validated = $request->validate($rules);
        if (Auth::user()->role !== 'officer') {
            if ($report->status !== 'New' || $report->user_id !== Auth::id()) {
                abort(403);
            }
        }
        $report->update($validated);
        return redirect()->route('reports.show', $report)->with('success', 'Laporan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:New,In Process,Referred,Closed'],
            'note' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $oldStatus = $report->status;
        $report->update([
            'status' => $validated['status'],
            'date_closed' => $validated['status'] === 'Closed' ? now() : null,
        ]);

        if ($oldStatus !== $validated['status']) {
            ReportUpdate::create([
                'report_id' => $report->id,
                'user_id' => Auth::id(),
                'status' => $validated['status'],
                'note' => $validated['note'],
            ]);
        }

        return redirect()->route('reports.show', $report)
            ->with('success', 'Status dan tindak lanjut berhasil diperbarui.');
    }

    public function destroy(Report $report)
    {
        $this->authorizeView($report);
        if (Auth::user()->role !== 'officer' && ($report->status !== 'New' || $report->user_id !== Auth::id())) {
            abort(403);
        }
        $report->delete();
        return redirect()->route('reports.index')->with('success', 'Laporan berhasil dihapus.');
    }

    private function authorizeView(Report $report): void
    {
        if (Auth::user()->role !== 'officer' && $report->user_id !== null && $report->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
