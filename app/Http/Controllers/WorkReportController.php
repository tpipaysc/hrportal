<?php
namespace App\Http\Controllers;

use App\Models\WorkReport;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Auth;

class WorkReportController extends Controller
{
    // Superadmin - View all reports datewise
    public function index(Request $request)
    {
        $date = $request->date ?? now()->toDateString();
        
        $query = WorkReport::with('user');
        
        // If date range is provided
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('report_date', [$request->from_date, $request->to_date]);
        } else {
            // Default to single date
            $query->where('report_date', $date);
        }
        
        // Filter by employee
        if ($request->filled('employee')) {
            $query->where('user_id', $request->employee);
        }
        
        $reports = $query->orderBy('report_date', 'desc')
            ->orderBy('user_id')
            ->get();
        
        // Get all users for filter dropdown
        $employees = \App\Models\User::orderBy('name')->get();

        return view('workreports.index', compact('reports', 'date', 'employees'));
    }

    // Staff - view his own reports
    public function myReports(Request $request)
    {
        $reports = WorkReport::where('user_id', Auth::id())
            ->orderBy('report_date', 'desc')
            ->get();

        return view('workreports.my', compact('reports'));
    }

    // Staff - Create new report
    public function create()
    {
        $today = now()->toDateString();

        // Check if already submitted today
        $already = WorkReport::where('user_id', Auth::id())
                    ->where('report_date', $today)
                    ->first();

        if ($already) {
            return back()->with('error', 'You already submitted today’s report.');
        }

        return view('workreports.create');
    }

    // Staff - Store new report
    public function store(Request $request)
    {
        $request->validate([
            'tasks_done' => 'required',
            'project_name' => 'nullable|string|max:255',
        ]);

        $today = now()->toDateString();

        // Check if already submitted today
        $already = WorkReport::where('user_id', Auth::id())
                    ->where('report_date', $today)
                    ->first();

        if ($already) {
            return back()->with('error', 'You already submitted today\'s report.');
        }

        WorkReport::create([
            'user_id' => Auth::id(),
            'report_date' => $today,
            'project_name' => $request->project_name,
            'tasks_done' => $request->tasks_done,
            'issues' => $request->issues,
            'next_plan' => $request->next_plan,
        ]);

        return redirect()->route('workreport.my')
            ->with('success', 'Work report submitted successfully.');
    }
}
