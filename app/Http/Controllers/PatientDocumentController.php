<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientDocumentController extends Controller
{
    // Allowlist only — rejects executables/scripts by never matching anything else.
    private const ALLOWED_MIMES = 'pdf,jpg,jpeg,png';
    private const MAX_KB = 5120; // 5 MB

    public function store(Request $request, Patient $patient)
    {
        $request->validate([
            'document_type' => 'required|in:IC,Insurance,Other',
            'document'      => 'required|file|mimes:' . self::ALLOWED_MIMES . '|max:' . self::MAX_KB,
        ]);

        $file = $request->file('document');

        // putFile() generates a random safe stored filename — the original name is
        // never used as a path, so it can't be used for path traversal or to smuggle
        // a dangerous extension onto disk.
        $path = $file->store('patient-documents/' . $patient->id, 'local');

        PatientDocument::create([
            'patient_id'    => $patient->id,
            'uploaded_by'   => auth()->id(),
            'document_type' => $request->document_type,
            'file_path'     => $path,
            'file_name'     => $file->getClientOriginalName(),
        ]);

        return back()->with('success', 'Document uploaded successfully!');
    }

    public function download(PatientDocument $patientDocument)
    {
        if (! Storage::disk('local')->exists($patientDocument->file_path)) {
            abort(404, 'File not found.');
        }

        return Storage::disk('local')->download($patientDocument->file_path, $patientDocument->file_name);
    }

    public function destroy(PatientDocument $patientDocument)
    {
        $patientId = $patientDocument->patient_id;

        Storage::disk('local')->delete($patientDocument->file_path);
        $patientDocument->delete();

        return redirect()->route('patients.show', $patientId)
            ->with('success', 'Document deleted successfully!');
    }
}
