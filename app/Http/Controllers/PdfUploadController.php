<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OfferLetter;
use App\Models\JoiningLetter;
use App\Models\AppointmentLetter;
use App\Models\HrPolicy;
use App\Models\Employee;
use Illuminate\Support\Facades\Storage;

class PdfUploadController extends Controller
{
    /**
     * Show letter upload form
     */
public function showUploadForm()
{
    $employees = Employee::orderBy('name')->get();
    return view('hr.letters.upload', compact('employees'));
}

    /**
     * Show policy upload form
     */
    public function showPolicyUploadForm()
    {
        return view('hr.policies.upload');
    }

    /**
     * Show policy list (for HR/Admin)
     */
    public function showPolicyList(Request $request)
    {
        $query = HrPolicy::with('uploader');

        // Apply filters
        if ($request->filled('category')) {
            $query->where('policy_category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        $policies = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('hr.policies.index', compact('policies'));
    }

    /**
     * Show policy list for staff (read-only view)
     */
    public function staffPoliciesView(Request $request)
    {
        $query = HrPolicy::where('status', 'active'); // Staff only sees active policies

        // Apply filters
        if ($request->filled('category')) {
            $query->where('policy_category', $request->category);
        }

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        $policies = $query->orderBy('created_at', 'desc')->paginate(12);

        return view('staff.policies', compact('policies'));
    }

    /**
     * Edit policy
     */
    public function editPolicy($id)
    {
        $policy = HrPolicy::findOrFail($id);
        return view('hr.policies.edit', compact('policy'));
    }

    /**
     * Update policy
     */
    public function updatePolicy(Request $request, $id)
    {
        $policy = HrPolicy::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'policy_category' => 'required|in:general,leave,attendance,conduct,safety,benefits,other',
            'status' => 'required|in:active,draft,expired',
            'effective_date' => 'nullable|date',
            'expiry_date' => 'nullable|date',
        ]);

        $policy->update([
            'title' => $request->title,
            'description' => $request->description,
            'policy_category' => $request->policy_category,
            'status' => $request->status,
            'effective_date' => $request->effective_date,
            'expiry_date' => $request->expiry_date,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'HR Policy updated successfully'
        ]);
    }

    /**
     * Delete policy
     */
    public function deletePolicy($id)
    {
        $policy = HrPolicy::findOrFail($id);
        
        // Delete the PDF file if it exists
        if ($policy->hasPdfFile()) {
            Storage::delete('public/' . $policy->pdf_path);
        }
        
        $policy->delete();

        return response()->json([
            'success' => true,
            'message' => 'HR Policy deleted successfully'
        ]);
    }

    /**
     * Store uploaded PDF for letters
     */
  public function store(Request $request)
{
    $request->validate([
        'letter_type' => 'required|in:offer,joining,appointment',
        'employee_id' => 'required|exists:employees,id',
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'pdf_file' => 'required|file|mimes:pdf|max:10240',
    ]);

    $pdfFile = $request->file('pdf_file');

    $fileName = time().'_'.$pdfFile->getClientOriginalName();
    $folder = "letters/{$request->letter_type}";
    $filePath = $pdfFile->storeAs($folder, $fileName, 'public');

    $letter = AppointmentLetter::create([
        'employee_id' => $request->employee_id,
        'type' => $request->letter_type,   // offer / joining / appointment
        'title' => $request->title,
        'description' => $request->description,
        'pdf_path' => $filePath,
        'uploaded_by' => auth()->id(),
        'status' => 'active',
    ]);

    return response()->json([
        'success' => true,
        'message' => ucfirst($request->letter_type).' letter uploaded successfully',
        'letter' => $letter
    ]);
}

    /**
     * Store HR Policy PDF
     */
    public function storePolicy(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'policy_category' => 'required|in:general,leave,attendance,conduct,safety,benefits,other',
            'pdf_file' => 'required|file|mimes:pdf|max:10240', // Max 10MB
            'status' => 'nullable|in:active,draft',
            'effective_date' => 'nullable|date',
            'expiry_date' => 'nullable|date',
        ]);

        $pdfFile = $request->file('pdf_file');
        
        // Store the PDF file
        $fileName = time() . '_' . $pdfFile->getClientOriginalName();
        $filePath = 'policies/' . $request->policy_category . '/' . $fileName;
        $pdfFile->storeAs('public/policies/' . $request->policy_category, $fileName);

        // Create HR Policy record
        $policy = HrPolicy::create([
            'title' => $request->title,
            'description' => $request->description,
            'policy_category' => $request->policy_category,
            'pdf_path' => $filePath,
            'uploaded_by' => auth()->id(),
            'status' => $request->status ?? 'active',
            'effective_date' => $request->effective_date,
            'expiry_date' => $request->expiry_date,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'HR Policy uploaded successfully',
            'policy' => $policy
        ]);
    }

    /**
     * Download PDF file
     */
    public function download($type, $id)
    {
        $document = null;
        
        switch ($type) {
            case 'offer':
                $document = OfferLetter::find($id);
                break;
            case 'joining':
                $document = JoiningLetter::find($id);
                break;
            case 'appointment':
                $document = AppointmentLetter::find($id);
                break;
            case 'policy':
                $document = HrPolicy::find($id);
                break;
        }
        
        if (!$document || !$document->hasPdfFile()) {
            return response()->json(['error' => 'Document not found'], 404);
        }
        
        // Check permissions
        if (auth()->user()->role === 'staff') {
            // Staff can download policies and their own letters
            if ($type === 'policy') {
                // All staff can download active policies
                if ($document->status !== 'active') {
                    return response()->json(['error' => 'Unauthorized'], 403);
                }
            } else {
                // Staff can only download their own documents
                // offer_letters use candidate_name, others use employee_name
                $nameColumn = ($type === 'offer') ? $document->candidate_name : $document->employee_name;
                if ($nameColumn !== auth()->user()->name) {
                    return response()->json(['error' => 'Unauthorized'], 403);
                }
            }
        }
        
        // Return the PDF file
        return response()->file(storage_path('app/public/' . $document->pdf_path));
    }

    /**
     * Staff documents view (returns a blade view)
     */
  public function staffDocumentsView()
{
    $employeeId = auth()->user()->employee->id;

    $documents = AppointmentLetter::where('employee_id', $employeeId)
        ->where('status', 'active')
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($letter) {
            return [
                'id' => $letter->id,
                'type' => $letter->type,
                'type_label' => ucfirst($letter->type) . ' Letter',
                'title' => $letter->title,
                'description' => $letter->description,
                'date' => $letter->created_at->format('d M, Y'),
                'download_url' => asset('storage/' . $letter->pdf_path),
            ];
        });

    return view('staff.documents', compact('documents'));
}



    /**
     * Get documents for staff dashboard (JSON API)
     */
    public function getStaffLetters()
    {
        $staffName = auth()->user()->name;
        $documents = collect();
        
        // Get offer letters (uses candidate_name column)
        $offerLetters = OfferLetter::where('candidate_name', $staffName)
            ->where('status', 'active')
            ->get()
            ->map(function ($letter) {
                return [
                    'id' => $letter->id,
                    'type' => 'offer',
                    'title' => 'Offer Letter: ' . ($letter->position ?? 'Position'),
                    'description' => $letter->notes,
                    'date' => $letter->created_at->format('d M, Y'),
                    'download_url' => route('pdf.download', ['type' => 'offer', 'id' => $letter->id])
                ];
            });

        // Get joining letters (uses employee_name column)
        $joiningLetters = JoiningLetter::where('employee_name', $staffName)
            ->where('status', 'active')
            ->get()
            ->map(function ($letter) {
                return [
                    'id' => $letter->id,
                    'type' => 'joining',
                    'title' => 'Joining Letter: ' . ($letter->position ?? 'Position'),
                    'description' => $letter->notes,
                    'date' => $letter->created_at->format('d M, Y'),
                    'download_url' => route('pdf.download', ['type' => 'joining', 'id' => $letter->id])
                ];
            });

        // Get appointment letters (uses employee_name column)
        $appointmentLetters = AppointmentLetter::where('employee_name', $staffName)
            ->where('status', 'active')
            ->get()
            ->map(function ($letter) {
                return [
                    'id' => $letter->id,
                    'type' => 'appointment',
                    'title' => 'Appointment Letter: ' . ($letter->title ?? 'Appointment'),
                    'description' => $letter->description,
                    'date' => $letter->created_at->format('d M, Y'),
                    'download_url' => route('pdf.download', ['type' => 'appointment', 'id' => $letter->id])
                ];
            });

        // Get active HR policies
        $policies = HrPolicy::active()
            ->select('id', 'title', 'description', 'policy_category', 'pdf_path', 'created_at')
            ->get()
            ->map(function ($policy) {
                $categoryName = HrPolicy::getCategories()[$policy->policy_category] ?? 'Policy';
                return [
                    'id' => $policy->id,
                    'type' => 'policy',
                    'title' => $categoryName . ': ' . $policy->title,
                    'description' => $policy->description,
                    'date' => $policy->created_at->format('d M, Y'),
                    'download_url' => route('pdf.download', ['type' => 'policy', 'id' => $policy->id])
                ];
            });

        // Combine all documents and sort by date
        $allDocuments = $offerLetters->concat($joiningLetters)
                                    ->concat($appointmentLetters)
                                    ->concat($policies)
                                    ->sortByDesc('date');

        return response()->json([
            'success' => true,
            'documents' => $allDocuments->values()
        ]);
    }
}
