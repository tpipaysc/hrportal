<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OfferLetter;
use App\Models\JoiningLetter;
use App\Models\Certificate;

class LetterController extends Controller
{
    /**
     * Generate PDF for offer letter
     */
    public function generateOfferLetter(Request $request)
    {
        $request->validate([
            'candidate_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'salary' => 'required|numeric',
            'joining_date' => 'required|date',
            'candidate_email' => 'required|email',
            'candidate_phone' => 'required|string|max:20',
            'reporting_manager' => 'nullable|string|max:255',
            'probation_period' => 'nullable|string|max:100',
        ]);

        $offerLetter = OfferLetter::create([
            'candidate_name' => $request->candidate_name,
            'position' => $request->position,
            'department' => $request->department,
            'salary' => $request->salary,
            'joining_date' => $request->joining_date,
            'candidate_email' => $request->candidate_email,
            'candidate_phone' => $request->candidate_phone,
            'status' => 'generated',
            'generated_by' => auth()->id(),
            'reporting_manager' => $request->reporting_manager,
            'probation_period' => $request->probation_period ?? '3 months',
        ]);

        // Generate PDF content
        $pdfContent = $this->generateOfferLetterPDF($offerLetter);
        
        // Store PDF (in real app, you'd use a PDF library like DomPDF)
        $pdfPath = 'offer_letters/offer_' . $offerLetter->id . '.pdf';
        
        // For now, just store the content
        file_put_contents(storage_path('app/' . $pdfPath), $pdfContent);
        
        $offerLetter->update(['pdf_path' => $pdfPath]);

        return response()->json([
            'success' => true,
            'message' => 'Offer letter generated successfully',
            'download_url' => route('staff.documents.download', ['type' => 'offer', 'id' => $offerLetter->id])
        ]);
    }

    /**
     * Generate PDF for joining letter
     */
    public function generateJoiningLetter(Request $request)
    {
        $request->validate([
            'employee_name' => 'required|string|max:255',
            'employee_id' => 'nullable|exists:employees,id',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'joining_date' => 'required|date',
            'salary' => 'required|numeric',
            'reporting_manager' => 'nullable|string|max:255',
            'work_location' => 'nullable|string|max:255',
        ]);

        $joiningLetter = JoiningLetter::create([
            'employee_id' => $request->employee_id,
            'employee_name' => $request->employee_name,
            'position' => $request->position,
            'department' => $request->department,
            'joining_date' => $request->joining_date,
            'salary' => $request->salary,
            'reporting_manager' => $request->reporting_manager,
            'work_location' => $request->work_location,
            'start_date' => $request->joining_date,
            'status' => 'generated',
            'generated_by' => auth()->id(),
        ]);

        // Generate PDF content
        $pdfContent = $this->generateJoiningLetterPDF($joiningLetter);
        
        // Store PDF
        $pdfPath = 'joining_letters/joining_' . $joiningLetter->id . '.pdf';
        file_put_contents(storage_path('app/' . $pdfPath), $pdfContent);
        
        $joiningLetter->update(['pdf_path' => $pdfPath]);

        return response()->json([
            'success' => true,
            'message' => 'Joining letter generated successfully',
            'download_url' => route('staff.documents.download', ['type' => 'joining', 'id' => $joiningLetter->id])
        ]);
    }

    /**
     * Generate appointment letter PDF content
     */
    private function generateOfferLetterPDF($offerLetter)
    {
        $content = "
        <div style='font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px;'>
            <div style='text-align: center; margin-bottom: 30px;'>
                <h1 style='color: #333; margin: 0;'>OFFER LETTER</h1>
                <p style='color: #666; margin: 5px 0;'>" . ($offerLetter->company_name ?? 'Your Company Name') . "</p>
                <p style='color: #666; margin: 5px 0;'>" . ($offerLetter->company_address ?? 'Company Address') . "</p>
            </div>
            
            <div style='margin-bottom: 30px;'>
                <p><strong>Date:</strong> " . now()->format('d M, Y') . "</p>
                <p><strong>To:</strong> " . $offerLetter->candidate_name . "</p>
                <p><strong>Email:</strong> " . $offerLetter->candidate_email . "</p>
                <p><strong>Phone:</strong> " . $offerLetter->candidate_phone . "</p>
            </div>
            
            <div style='margin-bottom: 30px;'>
                <h3 style='color: #333;'>Subject: Offer of Employment</h3>
                <p>Dear " . $offerLetter->candidate_name . ",</p>
                
                <p>We are pleased to offer you the position of <strong>" . $offerLetter->position . "</strong> in the <strong>" . $offerLetter->department . "</strong> department.</p>
                
                <p><strong>Employment Details:</strong></p>
                <ul>
                    <li><strong>Position:</strong> " . $offerLetter->position . "</li>
                    <li><strong>Department:</strong> " . $offerLetter->department . "</li>
                    <li><strong>Salary:</strong> ₹" . number_format($offerLetter->salary, 2) . " per annum</li>
                    <li><strong>Reporting Manager:</strong> " . ($offerLetter->reporting_manager ?? 'To be assigned') . "</li>
                    <li><strong>Probation Period:</strong> " . ($offerLetter->probation_period ?? '3 months') . "</li>
                    <li><strong>Proposed Joining Date:</strong> " . $offerLetter->joining_date->format('d M, Y') . "</li>
                </ul>
                
                <p>This offer is contingent upon the satisfactory completion of background checks and reference verification.</p>
                
                <p>Please confirm your acceptance of this offer by signing and returning this letter by " . now()->addDays(7)->format('d M, Y') . ".</p>
                
                <p>We look forward to welcoming you to our team.</p>
                
                <p>Sincerely,<br>
                <strong>HR Department</strong><br>
                " . ($offerLetter->company_name ?? 'Your Company Name') . "
                </p>
            </div>
        </div>
        ";
        
        return $content;
    }

    /**
     * Generate joining letter PDF content
     */
    private function generateJoiningLetterPDF($joiningLetter)
    {
        $content = "
        <div style='font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px;'>
            <div style='text-align: center; margin-bottom: 30px;'>
                <h1 style='color: #333; margin: 0;'>JOINING LETTER</h1>
                <p style='color: #666; margin: 5px 0;'>" . ($joiningLetter->company_name ?? 'Your Company Name') . "</p>
                <p style='color: #666; margin: 5px 0;'>" . ($joiningLetter->company_address ?? 'Company Address') . "</p>
            </div>
            
            <div style='margin-bottom: 30px;'>
                <p><strong>Date:</strong> " . now()->format('d M, Y') . "</p>
                <p><strong>Employee Name:</strong> " . $joiningLetter->employee_name . "</p>
            </div>
            
            <div style='margin-bottom: 30px;'>
                <h3 style='color: #333;'>Welcome to Our Team!</h3>
                <p>Dear " . $joiningLetter->employee_name . ",</p>
                
                <p>Welcome to " . ($joiningLetter->company_name ?? 'Our Company') . "! We are delighted to confirm your joining as a valuable member of our team.</p>
                
                <p><strong>Employment Details:</strong></p>
                <ul>
                    <li><strong>Position:</strong> " . $joiningLetter->position . "</li>
                    <li><strong>Department:</strong> " . $joiningLetter->department . "</li>
                    <li><strong>Salary:</strong> ₹" . number_format($joiningLetter->salary, 2) . " per annum</li>
                    <li><strong>Reporting Manager:</strong> " . ($joiningLetter->reporting_manager ?? 'To be assigned') . "</li>
                    <li><strong>Work Location:</strong> " . ($joiningLetter->work_location ?? 'Main Office') . "</li>
                    <li><strong>Start Date:</strong> " . $joiningLetter->start_date->format('d M, Y') . "</li>
                    <li><strong>Probation Period:</strong> " . ($joiningLetter->probation_period ?? '3 months') . "</li>
                </ul>
                
                <p>We believe your skills and experience will be valuable assets to our organization, and we look forward to working with you.</p>
                
                <p>If you have any questions or need assistance, please don't hesitate to reach out to your HR representative.</p>
                
                <p>Best regards,<br>
                <strong>HR Department</strong><br>
                " . ($joiningLetter->company_name ?? 'Your Company Name') . "
                </p>
            </div>
        </div>
        ";
        
        return $content;
    }

    /**
     * Download document for staff
     */
    public function downloadDocument($type, $id)
    {
        $document = null;
        
        switch ($type) {
            case 'offer':
                $document = OfferLetter::find($id);
                break;
            case 'joining':
                $document = JoiningLetter::find($id);
                break;
            case 'certificate':
                $document = Certificate::find($id);
                break;
        }
        
        if (!$document) {
            return response()->json(['error' => 'Document not found'], 404);
        }
        
        // Check if user has permission to download this document
        if (auth()->user()->role === 'staff') {
            // Staff can only download their own documents
            if ($document instanceof Certificate && $document->employee_id !== auth()->user()->employee_id) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
            
            if ($document instanceof JoiningLetter && $document->employee_name !== auth()->user()->name) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        }
        
        // For now, return the PDF content as text/html
        // In a real implementation, you'd use a PDF library to generate actual PDF files
        $pdfContent = $this->generatePDFContent($document);
        
        $filename = $type . '_letter_' . $id . '.html';
        
        return response($pdfContent, 200, [
            'Content-Type' => 'text/html',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }

    /**
     * Get documents available for current staff user
     */
    public function getStaffDocuments()
    {
        $documents = [];
        
        // Get certificates
        $certificates = Certificate::where('employee_id', auth()->user()->employee_id)
            ->select('id', 'type', 'description', 'created_at')
            ->get()
            ->map(function ($cert) {
                return [
                    'id' => $cert->id,
                    'type' => 'certificate',
                    'title' => ucfirst($cert->type) . ' Certificate',
                    'description' => $cert->description,
                    'date' => $cert->created_at->format('d M, Y'),
                    'download_url' => route('staff.documents.download', ['type' => 'certificate', 'id' => $cert->id])
                ];
            });
        
        // Get joining letters (if any for this user)
        $joiningLetters = JoiningLetter::where('employee_name', auth()->user()->name)
            ->select('id', 'employee_name', 'position', 'joining_date', 'created_at')
            ->get()
            ->map(function ($letter) {
                return [
                    'id' => $letter->id,
                    'type' => 'joining',
                    'title' => 'Joining Letter',
                    'description' => 'Position: ' . $letter->position . ', Date: ' . $letter->joining_date->format('d M, Y'),
                    'date' => $letter->created_at->format('d M, Y'),
                    'download_url' => route('staff.documents.download', ['type' => 'joining', 'id' => $letter->id])
                ];
            });
        
        $documents = $certificates->concat($joiningLetters)->sortByDesc('date');
        
        return response()->json([
            'success' => true,
            'documents' => $documents
        ]);
    }

    /**
     * Generate PDF content based on document type
     */
    private function generatePDFContent($document)
    {
        if ($document instanceof Certificate) {
            return $this->generateCertificatePDF($document);
        }
        
        if ($document instanceof JoiningLetter) {
            return $this->generateJoiningLetterPDF($document);
        }
        
        if ($document instanceof OfferLetter) {
            return $this->generateOfferLetterPDF($document);
        }
        
        return '<p>Document type not supported</p>';
    }

    /**
     * Generate certificate PDF content
     */
    private function generateCertificatePDF($certificate)
    {
        $content = "
        <div style='font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; border: 2px solid #333;'>
            <div style='text-align: center; margin-bottom: 30px;'>
                <h1 style='color: #333; margin: 0;'>CERTIFICATE</h1>
                <p style='color: #666; margin: 5px 0;'>" . ($certificate->company_name ?? 'Your Company Name') . "</p>
            </div>
            
            <div style='margin-bottom: 30px; text-align: center;'>
                <h2 style='color: #333;'>This is to certify that</h2>
                <h1 style='color: #333; margin: 20px 0;'>" . auth()->user()->name . "</h1>
                <p style='font-size: 18px;'>has successfully completed</p>
                <h2 style='color: #333;'>" . ucfirst($certificate->type) . " Training</h2>
            </div>
            
            <div style='margin-bottom: 30px; text-align: center;'>
                <p style='color: #666;'>" . ($certificate->description ?? 'Certificate Description') . "</p>
            </div>
            
            <div style='margin-top: 50px; text-align: right;'>
                <p><strong>Date:</strong> " . $certificate->created_at->format('d M, Y') . "</p>
                <p><strong>Authorized Signature</strong></p>
                <br><br>
                <p>" . ($certificate->company_name ?? 'Your Company Name') . "</p>
            </div>
        </div>
        ";
        
        return $content;
    }
}
