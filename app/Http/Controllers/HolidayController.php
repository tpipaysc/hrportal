<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Holiday;

class HolidayController extends Controller
{
    /**
     * Display a listing of holidays (HR/Admin view)
     */
    public function index(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $holidays = Holiday::forYear($year)
            ->orderBy('holiday_date', 'asc')
            ->paginate(10);

        $stats = [
            'total' => Holiday::forYear($year)->count(),
            'national' => Holiday::forYear($year)->where('holiday_type', 'national')->count(),
            'religious' => Holiday::forYear($year)->where('holiday_type', 'religious')->count(),
            'company' => Holiday::forYear($year)->where('holiday_type', 'company')->count(),
            'optional' => Holiday::forYear($year)->where('holiday_type', 'optional')->count(),
        ];

        return view('hr.holidays.index', compact('holidays', 'year', 'stats'));
    }

    /**
     * Display holidays for staff (read-only view)
     */
    public function staffHolidaysView(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $type = $request->get('type');
        
        $query = Holiday::forYear($year)->orderBy('holiday_date', 'asc');
        
        if ($type) {
            $query->where('holiday_type', $type);
        }
        
        $holidays = $query->get();

        return view('staff.holidays', compact('holidays', 'year'));
    }

    /**
     * Show the form for creating a new holiday
     */
    public function create()
    {
        return view('hr.holidays.create');
    }

    /**
     * Store a newly created holiday in storage
     */
    public function store(Request $request)
    {
        $request->validate([
            'holiday_name' => 'required|string|max:255',
            'holiday_date' => 'required|date',
            'holiday_type' => 'required|in:national,religious,company,optional',
            'description' => 'nullable|string',
            'is_recurring' => 'boolean',
        ]);

        Holiday::create([
            'holiday_name' => $request->holiday_name,
            'holiday_date' => $request->holiday_date,
            'holiday_type' => $request->holiday_type,
            'description' => $request->description,
            'is_recurring' => $request->boolean('is_recurring'),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('hr.holidays.index')
                        ->with('success', 'Holiday created successfully.');
    }

    /**
     * Display the specified holiday
     */
    public function show(Holiday $holiday)
    {
        return view('hr.holidays.show', compact('holiday'));
    }

    /**
     * Show the form for editing the specified holiday
     */
    public function edit(Holiday $holiday)
    {
        return view('hr.holidays.edit', compact('holiday'));
    }

    /**
     * Update the specified holiday in storage
     */
    public function update(Request $request, Holiday $holiday)
    {
        $request->validate([
            'holiday_name' => 'required|string|max:255',
            'holiday_date' => 'required|date',
            'holiday_type' => 'required|in:national,religious,company,optional',
            'description' => 'nullable|string',
            'is_recurring' => 'boolean',
        ]);

        $holiday->update([
            'holiday_name' => $request->holiday_name,
            'holiday_date' => $request->holiday_date,
            'holiday_type' => $request->holiday_type,
            'description' => $request->description,
            'is_recurring' => $request->boolean('is_recurring'),
        ]);

        return redirect()->route('hr.holidays.index')
                        ->with('success', 'Holiday updated successfully.');
    }

    /**
     * Remove the specified holiday from storage
     */
    public function destroy(Holiday $holiday)
    {
        $holiday->delete();

        return redirect()->route('hr.holidays.index')
                        ->with('success', 'Holiday deleted successfully.');
    }

    /**
     * Get upcoming holidays
     */
    public function upcoming(Request $request, $days = 30)
    {
        $holidays = Holiday::upcoming($days)
            ->orderBy('holiday_date', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $holidays->map(function ($holiday) {
                return [
                    'id' => $holiday->id,
                    'name' => $holiday->holiday_name,
                    'date' => $holiday->holiday_date->format('Y-m-d'),
                    'type' => $holiday->holiday_type_display,
                ];
            })
        ]);
    }

    /**
     * Get holiday calendar data
     */
    public function calendar(Request $request, $year = null)
    {
        $year = $year ?: date('Y');
        $holidays = Holiday::forYear($year)->get();

        $calendarData = $holidays->map(function ($holiday) {
            return [
                'id' => $holiday->id,
                'title' => $holiday->holiday_name,
                'start' => $holiday->holiday_date->format('Y-m-d'),
                'type' => $holiday->holiday_type,
                'description' => $holiday->description,
            ];
        });

        return response()->json($calendarData);
    }

    /**
     * Bulk create holidays
     */
    public function bulkStore(Request $request)
    {
        $request->validate([
            'holidays' => 'required|array',
            'holidays.*.holiday_name' => 'required|string|max:255',
            'holidays.*.holiday_date' => 'required|date',
            'holidays.*.holiday_type' => 'required|in:national,religious,company,optional',
        ]);

        $created = 0;
        foreach ($request->holidays as $holidayData) {
            Holiday::updateOrCreate(
                [
                    'holiday_name' => $holidayData['holiday_name'],
                    'holiday_date' => $holidayData['holiday_date'],
                ],
                [
                    'holiday_type' => $holidayData['holiday_type'],
                    'created_by' => auth()->id(),
                ]
            );
            $created++;
        }

        return redirect()->route('hr.holidays.index')
                        ->with('success', "Successfully created/updated {$created} holidays.");
    }
}
