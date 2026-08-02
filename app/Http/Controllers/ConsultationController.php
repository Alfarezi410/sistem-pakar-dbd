<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Symptom;
use App\Services\ExpertSystemService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class ConsultationController extends Controller
{
    protected $expertSystem;

    public function __construct(ExpertSystemService $expertSystem)
    {
        $this->expertSystem = $expertSystem;
    }

    public function index()
    {
        // Reset session untuk konsultasi baru
        session()->forget('consultation_data');
        session()->put('consultation_session_id', Str::uuid());
        
        return redirect()->route('consultation.step', ['step' => 1]);
    }

    public function step($step)
    {
        if (!in_array($step, [1, 2, 3])) {
            return redirect()->route('consultation.index');
        }

        $data = session('consultation_data', []);

        if ($step == 2) {
            $symptoms = Symptom::all();
            return view("consultation.step{$step}", compact('data', 'step', 'symptoms'));
        }

        if ($step == 3) {
            $symptomLabels = Symptom::all()->pluck('name', 'code')->toArray();
            return view("consultation.step{$step}", compact('data', 'step', 'symptomLabels'));
        }
        
        return view("consultation.step{$step}", compact('data', 'step'));
    }

    public function processStep(Request $request, $step)
    {
        $data = session('consultation_data', []);
        
        switch ($step) {
            case 1:
                $validated = $request->validate([
                    'age' => 'required|integer|min:1|max:120',
                    'gender' => 'required|in:male,female',
                    'location' => 'nullable|string|max:255',
                    'fever_days' => 'required|integer|min:1|max:30',
                ]);
                $data['personal_data'] = $validated;
                break;
                
            case 2:
                $validated = $request->validate([
                    'symptoms' => 'required|array',
                    'symptoms.*' => 'required|in:ringan,sedang,berat',
                ]);
                $data['symptoms'] = $validated['symptoms'];
                break;
                
            case 3:
                // Proses analisis
                return $this->analyze($request);
        }
        
        session(['consultation_data' => $data]);
        
        $nextStep = $step + 1;
        if ($nextStep > 3) {
            return redirect()->route('consultation.step', ['step' => 3]);
        }
        
        return redirect()->route('consultation.step', ['step' => $nextStep]);
    }

    public function analyze(Request $request)
    {
        $data = session('consultation_data', []);
        
        if (empty($data['personal_data']) || empty($data['symptoms'])) {
            return redirect()->route('consultation.index')
                ->with('error', 'Data konsultasi tidak lengkap. Silakan mulai ulang.');
        }

        // Analisis menggunakan Expert System
        $result = $this->expertSystem->analyze($data);
        
        // Simpan ke database
        $consultation = Consultation::create([
            'user_id' => auth()->id(),
            'user_data' => $data,
            'result' => $result,
            'session_id' => session('consultation_session_id'),
        ]);

        // Clear session
        session()->forget(['consultation_data', 'consultation_session_id']);
        
        return redirect()->route('consultation.result', ['id' => $consultation->id]);
    }

    public function result($id)
    {
        $consultation = Consultation::findOrFail($id);
        $symptomLabels = Symptom::all()->pluck('name', 'code')->toArray();
        
        return view('consultation.result', compact('consultation', 'symptomLabels'));
    }

    public function history()
    {
        $consultations = Consultation::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
        
        return view('consultation.history', compact('consultations'));
    }

    public function downloadPdf($id)
    {
        $consultation = Consultation::findOrFail($id);
        
        // Generate PDF
        $pdf = Pdf::loadView('consultation.pdf', compact('consultation'));
        
        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');
        
        // Set options for better rendering
        $pdf->setOptions([
            'dpi' => 150,
            'defaultFont' => 'DejaVu Sans',
            'isHtml5ParserEnabled' => true,
            'isPhpEnabled' => true,
            'isRemoteEnabled' => true,
        ]);
        
        // Generate filename
        $filename = 'Hasil_Konsultasi_DBD_' . $consultation->created_at->format('Y-m-d_H-i-s') . '.pdf';
        
        // Download PDF
        return $pdf->download($filename);
    }
}