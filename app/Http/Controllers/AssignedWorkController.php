<?php

namespace App\Http\Controllers;

use App\Models\AssignWork;
use Illuminate\Http\Request;

class AssignedWorkController extends Controller
{
    
    
    
public function index(Request $request)
{
    $status = $request->status;
    $project = $request->project;

    // Get unique projects for dropdown
    $projects = AssignWork::select('project_name')->distinct()->pluck('project_name');

    $query = AssignWork::with('employee')->orderBy('created_at', 'desc');

    // STATUS FILTER
    if ($status && $status !== 'all') {
        $query->where('status', $status);
    }

    // PROJECT FILTER
    if ($project && $project !== 'all') {
        $query->where('project_name', $project);
    }

    $assignWorks = $query->get();

    return view('employee.assignedwork', compact('assignWorks', 'status', 'project', 'projects'));
}

    
   public function myAssignedWork(Request $request)
{
    $query = AssignWork::where('employee_id', auth()->user()->employee_id);

    // Filter by work_date
    if ($request->filled('work_date')) {
        $query->whereDate('work_date', $request->work_date);
    }

    // Filter by status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Sort by date
    $sort = $request->get('sort', 'desc'); // default latest first
    $query->orderBy('work_date', $sort);

    // Paginate results
    $works = $query->paginate(10)->withQueryString();

    return view('staff.assigned-work', compact('works'));
}



public function update(Request $request, $id)
{
    $request->validate([
        'status' => 'required|string',
        'notes'  => 'nullable|string',
    ]);

    $work = AssignWork::findOrFail($id);

    // Allow only their own assigned work
    if ($work->employee_id != auth()->user()->employee_id) {
        abort(403);
    }

    // Update assigned work
    $work->status = $request->status;
    $work->notes = $request->notes;
    $work->save();

    // --- AUTO CREATE WORK REPORT IF COMPLETED ---
    if ($request->status === 'Completed') {

        // Prevent duplicate report
        $exists = \App\Models\WorkReport::where('user_id', auth()->id())
                    ->where('report_date', $work->work_date)
                    ->where('tasks_done', $work->work_details)
                    ->first();

        if (!$exists) {
            \App\Models\WorkReport::create([
                'user_id'      => auth()->id(),
                'report_date'  => $work->work_date,
                'tasks_done'   => $work->work_details,
                'issues'       => $request->notes ?? '',
                'next_plan'    => 'Task completed successfully',
                'project_name' => $work->project_name, // <-- Added project name
            ]);
        }
    }

    return back()->with('success', 'Work updated successfully!');
}


}
