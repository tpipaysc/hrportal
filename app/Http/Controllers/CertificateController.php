<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Certificate;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use App\Mail\CertificateMail;

class CertificateController extends Controller
{
    public function myCertificates()
{
    $employeeId = auth()->user()->employee_id;

    if (!$employeeId) {
        abort(403, 'No employee linked.');
    }

    $certificates = Certificate::where('employee_id', $employeeId)
        ->latest()
        ->get();

    return view('certificates.index', compact('certificates'));
}



public function store(Request $request)
{
    $request->validate([
        'doc_label' => 'required|string|max:255',
        'doc_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:4096',
    ]);

    $employeeId = auth()->user()->employee_id;

    if (!$employeeId) {
        abort(403, 'No employee linked.');
    }

    $filePath = $request->file('doc_file')
        ->store('certificate_docs', 'public');

    Certificate::create([
        'employee_id' => $employeeId,
        'type' => 'staff_document', // auto type
        'doc_label' => $request->doc_label,
        'file_path' => $filePath,
        'generated_by' => auth()->id(),
    ]);

    return back()->with('success', 'Document uploaded successfully.');
}



  

   
   

}
