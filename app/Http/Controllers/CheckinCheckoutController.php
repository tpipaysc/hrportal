<?php

namespace App\Http\Controllers;

use App\Models\CheckinCheckout;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class CheckinCheckoutController extends Controller
{
    /**
     * Display all check-in/check-out records
     */
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $date = $request->get('date', '');
        $userId = $request->get('user_id', '');
        $page = $request->get('page', 1);

        $query = CheckinCheckout::with('user', 'user.employee');

        // Filter by user/employee
        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhereHas('user.employee', function ($q) use ($search) {
                $q->where('employee_id', 'like', "%{$search}%");
            });
        }

        // Filter by specific user
        if ($userId) {
            $query->where('user_id', $userId);
        }

        // Filter by date
        if ($date) {
            $query->whereDate('checkin', $date);
        }

        $checkinCheckout = $query->orderBy('checkin', 'desc')->paginate(20);

        $users = User::where('role', '!=', 'superadmin')
            ->where('role', '!=', 'admin')
            ->with('employee')
            ->get();

        return view('checkin-checkout.index', compact('checkinCheckout', 'users', 'search', 'date', 'userId'));
    }

    /**
     * Show check-in/check-out history for a specific user
     */
    public function userHistory($userId)
    {
        $user = User::findOrFail($userId);
        $checkinCheckout = CheckinCheckout::where('user_id', $userId)
            ->orderBy('checkin', 'desc')
            ->paginate(20);

        return view('checkin-checkout.user-history', compact('user', 'checkinCheckout'));
    }

    /**
     * Export check-in/check-out data to Excel
     */
    public function export(Request $request)
    {
        $date = $request->get('date', '');
        $userId = $request->get('user_id', '');
        $format = $request->get('format', 'excel');

        $query = CheckinCheckout::with('user', 'user.employee');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($date) {
            $query->whereDate('checkin', $date);
        }

        $data = $query->orderBy('checkin', 'desc')->get();

        if ($format === 'csv') {
            $fileName = 'checkin-checkout-' . now()->format('Y-m-d-His') . '.csv';
            return response()->stream(function () use ($data) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['Date', 'Employee Name', 'Employee ID', 'Check-in', 'Check-out', 'Total Time']);
                
                foreach ($data as $record) {
                    fputcsv($handle, [
                        $record->checkin->format('Y-m-d'),
                        $record->user->name,
                        $record->user->employee->employee_id ?? 'N/A',
                        $record->checkin->format('Y-m-d H:i:s'),
                        $record->checkout ? $record->checkout->format('Y-m-d H:i:s') : 'Not checked out',
                        $record->totaltime ?? 'Ongoing',
                    ]);
                }
                fclose($handle);
            }, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename=' . $fileName,
            ]);
        }

        // Default Excel export
        $fileName = 'checkin-checkout-' . now()->format('Y-m-d-His') . '.xlsx';
        return response()->stream(function () use ($data) {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            
            $sheet->setCellValue('A1', 'Date');
            $sheet->setCellValue('B1', 'Employee Name');
            $sheet->setCellValue('C1', 'Employee ID');
            $sheet->setCellValue('D1', 'Check-in Time');
            $sheet->setCellValue('E1', 'Check-out Time');
            $sheet->setCellValue('F1', 'Total Time');
            
            $row = 2;
            foreach ($data as $record) {
                $sheet->setCellValue('A' . $row, $record->checkin->format('Y-m-d'));
                $sheet->setCellValue('B' . $row, $record->user->name);
                $sheet->setCellValue('C' . $row, $record->user->employee->employee_id ?? 'N/A');
                $sheet->setCellValue('D' . $row, $record->checkin->format('Y-m-d H:i:s'));
                $sheet->setCellValue('E' . $row, $record->checkout ? $record->checkout->format('Y-m-d H:i:s') : 'Not checked out');
                $sheet->setCellValue('F' . $row, $record->totaltime ?? 'Ongoing');
                $row++;
            }
            
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename=' . $fileName,
        ]);
    }

    /**
     * Get check-in/check-out stats for dashboard
     */
    public function stats(Request $request)
    {
        $date = $request->get('date', now()->toDateString());

        $stats = [
            'total_checked_in' => CheckinCheckout::whereDate('checkin', $date)->count(),
            'total_checked_out' => CheckinCheckout::whereDate('checkin', $date)->whereNotNull('checkout')->count(),
            'still_checked_in' => CheckinCheckout::whereDate('checkin', $date)->whereNull('checkout')->count(),
            'date' => $date,
        ];

        return response()->json($stats);
    }

    /**
     * View today's check-in/check-out summary
     */
    public function todaySummary()
    {
        $today = now()->toDateString();
        $checkinCheckout = CheckinCheckout::with('user', 'user.employee')
            ->whereDate('checkin', $today)
            ->orderBy('checkin', 'asc')
            ->paginate(20);

        return view('checkin-checkout.today-summary', compact('checkinCheckout'));
    }
}
