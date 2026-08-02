@extends('layouts.app')

@section('title', 'Hasil Konsultasi')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 print-container">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Print Header (Hidden on screen, visible on print) -->
        <div class="print-header hidden print:block">
            <h1>SISTEM PAKAR DETEKSI DINI DBD</h1>
            <p>Hasil Konsultasi - {{ $consultation->created_at->format('d F Y, H:i') }} WIB</p>
            <p>ID Konsultasi: #{{ str_pad($consultation->id, 6, '0', STR_PAD_LEFT) }}</p>
        </div>

        <!-- Screen Header -->
        <div class="text-center mb-8 print:hidden">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Hasil Analisis</h1>
            <p class="text-gray-600">{{ $consultation->created_at->format('d M Y, H:i') }} WIB</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Result -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Diagnosis Card -->
                <div class="bg-white rounded-lg shadow-lg p-6 print-result">
                    <div class="text-center mb-6">
                        @php
                        $riskLevel = $consultation->risk_level;
                        $confidence = $consultation->confidence;
                        $diagnosis = $consultation->diagnosis;
                        
                        $badgeClass = match($riskLevel) {
                            'tinggi' => 'bg-red-100 text-red-800 border-red-200',
                            'sedang' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                            'rendah' => 'bg-green-100 text-green-800 border-green-200',
                            default => 'bg-gray-100 text-gray-800 border-gray-200'
                        };
                        
                        $iconClass = match($riskLevel) {
                            'tinggi' => 'fas fa-exclamation-triangle text-red-500',
                            'sedang' => 'fas fa-exclamation-circle text-yellow-500',
                            'rendah' => 'fas fa-check-circle text-green-500',
                            default => 'fas fa-info-circle text-gray-500'
                        };
                        @endphp
                        
                        <div class="mb-4">
                            <i class="{{ $iconClass }} text-6xl"></i>
                        </div>
                        
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ $diagnosis }}</h2>
                        
                        <div class="inline-flex items-center px-4 py-2 rounded-full border {{ $badgeClass }}">
                            <span class="font-semibold">Tingkat Keyakinan: {{ $confidence }}%</span>
                        </div>
                    </div>

                    <!-- Confidence Circle -->
                    <div class="flex justify-center mb-6">
                        <div class="relative w-32 h-32">
                            <svg class="w-32 h-32 transform -rotate-90" viewBox="0 0 36 36">
                                <path class="text-gray-300" stroke="currentColor" stroke-width="3" fill="none" 
                                      d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                                <path class="{{ $riskLevel == 'tinggi' ? 'text-red-500' : ($riskLevel == 'sedang' ? 'text-yellow-500' : 'text-green-500') }}" 
                                      stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round"
                                      stroke-dasharray="{{ $confidence }}, 100"
                                      d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span class="text-2xl font-bold text-gray-700">{{ $confidence }}%</span>
                            </div>
                        </div>
                    </div>

                    <!-- Warning for High Risk -->
                    @if($riskLevel == 'tinggi')
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3 mt-1"></i>
                            <div>
                                <h4 class="text-red-900 font-semibold mb-2">Segera Konsultasi ke Dokter!</h4>
                                <p class="text-red-800 text-sm">
                                    Hasil analisis menunjukkan kemungkinan tinggi terkena DBD. Segera konsultasi ke dokter atau rumah sakit terdekat untuk pemeriksaan lebih lanjut dan penanganan yang tepat.
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Recommendations -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">
                        <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                        Rekomendasi Tindakan
                    </h3>
                    <div class="space-y-3">
                        @foreach($consultation->result['recommendations'] ?? [] as $recommendation)
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                            <p class="text-gray-700">{{ $recommendation }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Symptoms Analysis -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">
                        <i class="fas fa-chart-bar text-blue-500 mr-2"></i>
                        Analisis Gejala
                    </h3>
                    <div class="space-y-4">
                        @foreach($consultation->result['symptoms_analyzed'] ?? [] as $symptom => $severity)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <span class="text-gray-700">{{ $symptomLabels[$symptom] ?? $symptom }}</span>
                                <span class="ml-2 px-2 py-1 rounded-full text-xs font-medium
                                    {{ $severity == 'ringan' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $severity == 'sedang' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $severity == 'berat' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ ucfirst($severity) }}
                                </span>
                            </div>
                            @if(isset($consultation->result['cf_values'][$symptom]))
                            <div class="text-sm text-gray-600">
                                CF: {{ number_format($consultation->result['cf_values'][$symptom], 2) }}
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6 no-print">
                <!-- Action Buttons -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Tindakan</h3>
                    <div class="space-y-3">
                        <button onclick="window.print()" 
                                class="w-full bg-blue-600 text-white px-4 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                            <i class="fas fa-print mr-2"></i>
                            Cetak Hasil
                        </button>
                        <a href="{{ route('consultation.download', $consultation->id) }}" 
                           class="block w-full bg-green-600 text-white px-4 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors text-center">
                            <i class="fas fa-download mr-2"></i>
                            Download PDF
                        </a>
                        <a href="{{ route('consultation.index') }}" 
                           class="block w-full bg-red-600 text-white px-4 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors text-center">
                            <i class="fas fa-redo mr-2"></i>
                            Konsultasi Ulang
                        </a>
                        <a href="{{ route('consultation.history') }}" 
                           class="block w-full bg-gray-600 text-white px-4 py-3 rounded-lg font-semibold hover:bg-gray-700 transition-colors text-center">
                            <i class="fas fa-history mr-2"></i>
                            Lihat Riwayat
                        </a>
                    </div>
                </div>

                <!-- Patient Data -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Pasien</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Umur:</span>
                            <span class="font-medium">{{ $consultation->user_data['personal_data']['age'] }} tahun</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Jenis Kelamin:</span>
                            <span class="font-medium">
                                {{ $consultation->user_data['personal_data']['gender'] == 'male' ? 'Laki-laki' : 'Perempuan' }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Lama Demam:</span>
                            <span class="font-medium">Hari ke-{{ $consultation->user_data['personal_data']['fever_days'] }}</span>
                        </div>
                        @if(!empty($consultation->user_data['personal_data']['location']))
                        <div class="flex justify-between">
                            <span class="text-gray-600">Lokasi:</span>
                            <span class="font-medium">{{ $consultation->user_data['personal_data']['location'] }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Warning Signs -->
                @if(!empty($consultation->result['warning_signs']))
                <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-red-900 mb-4">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Tanda Bahaya
                    </h3>
                    <div class="space-y-2">
                        @foreach($consultation->result['warning_signs'] as $warning)
                        <div class="flex items-center text-red-800">
                            <i class="fas fa-circle text-red-500 text-xs mr-2"></i>
                            <span class="text-sm">{{ $symptomLabels[$warning] ?? $warning }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-4 p-3 bg-red-100 rounded-lg">
                        <p class="text-red-800 text-sm font-medium">
                            Segera konsultasi ke dokter atau rumah sakit terdekat!
                        </p>
                    </div>
                </div>
                @endif

                <!-- Disclaimer -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-yellow-900 mb-3">
                        <i class="fas fa-info-circle mr-2"></i>
                        Disclaimer
                    </h3>
                    <p class="text-yellow-800 text-sm">
                        Hasil ini hanya sebagai alat bantu deteksi dini. Konsultasi dengan tenaga medis profesional tetap diperlukan untuk diagnosis dan pengobatan yang tepat.
                    </p>
                </div>
            </div>
        </div>

        <!-- Print-only content (Hidden on screen, visible on print) -->
        <div class="hidden print:block">
            <!-- Patient Data for Print -->
            <div class="print-patient-data">
                <h3>Data Pasien</h3>
                <div class="print-grid">
                    <div class="print-row">
                        <div class="print-cell print-label">Umur:</div>
                        <div class="print-cell print-value">{{ $consultation->user_data['personal_data']['age'] }} tahun</div>
                    </div>
                    <div class="print-row">
                        <div class="print-cell print-label">Jenis Kelamin:</div>
                        <div class="print-cell print-value">{{ $consultation->user_data['personal_data']['gender'] == 'male' ? 'Laki-laki' : 'Perempuan' }}</div>
                    </div>
                    <div class="print-row">
                        <div class="print-cell print-label">Lama Demam:</div>
                        <div class="print-cell print-value">Hari ke-{{ $consultation->user_data['personal_data']['fever_days'] }}</div>
                    </div>
                    @if(!empty($consultation->user_data['personal_data']['location']))
                    <div class="print-row">
                        <div class="print-cell print-label">Lokasi:</div>
                        <div class="print-cell print-value">{{ $consultation->user_data['personal_data']['location'] }}</div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Main Result for Print -->
            <div class="print-result">
                <div class="print-result-header">
                    <h2>{{ $consultation->diagnosis }}</h2>
                    <div style="background: rgba(255, 255, 255, 0.2); padding: 8px 15px; border-radius: 20px; display: inline-block; font-weight: bold; font-size: 14px; margin-top: 10px;">
                        Tingkat Keyakinan: {{ $consultation->confidence }}%
                    </div>
                </div>
                <div class="print-result-body">
                    <div style="text-align: center; margin-bottom: 20px;">
                        @php
                        $printRiskClass = match($consultation->risk_level) {
                            'tinggi' => 'print-risk-tinggi',
                            'sedang' => 'print-risk-sedang',
                            'rendah' => 'print-risk-rendah',
                            default => 'print-risk-rendah'
                        };
                        @endphp
                        <div class="print-risk-badge {{ $printRiskClass }}">
                            Risiko {{ ucfirst($consultation->risk_level) }}
                        </div>
                    </div>

                    @if($consultation->risk_level == 'tinggi')
                    <div class="print-warning">
                        <h3>⚠️ PERINGATAN PENTING</h3>
                        <p>Hasil analisis menunjukkan kemungkinan tinggi terkena DBD. Segera konsultasi ke dokter atau rumah sakit terdekat untuk pemeriksaan lebih lanjut dan penanganan yang tepat.</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Symptoms Analysis for Print -->
            <div class="print-section">
                <h3>Analisis Gejala</h3>
                <table class="print-symptoms">
                    <thead>
                        <tr>
                            <th>Gejala</th>
                            <th>Tingkat Keparahan</th>
                            <th>Nilai CF</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($consultation->result['symptoms_analyzed'] ?? [] as $symptom => $severity)
                        <tr>
                            <td>{{ $symptomLabels[$symptom] ?? $symptom }}</td>
                            <td style="text-align: center;">{{ ucfirst($severity) }}</td>
                            <td style="text-align: center; font-family: monospace;">
                                {{ isset($consultation->result['cf_values'][$symptom]) ? number_format($consultation->result['cf_values'][$symptom], 3) : '-' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Warning Signs for Print -->
            @if(!empty($consultation->result['warning_signs']))
            <div class="print-warning">
                <h3>🚨 Tanda Bahaya Terdeteksi</h3>
                <p>Gejala berikut menunjukkan tanda bahaya yang memerlukan perhatian medis segera:</p>
                <ul style="margin-top: 10px; padding-left: 20px;">
                    @foreach($consultation->result['warning_signs'] as $warning)
                    <li style="margin: 5px 0;">• {{ $symptomLabels[$warning] ?? $warning }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Recommendations for Print -->
            <div class="print-recommendations">
                <h3>Rekomendasi Tindakan</h3>
                <ul>
                    @foreach($consultation->result['recommendations'] ?? [] as $recommendation)
                    <li>{{ $recommendation }}</li>
                    @endforeach
                </ul>
            </div>

            <!-- Disclaimer for Print -->
            <div class="print-disclaimer">
                <h3>⚠️ Disclaimer Penting</h3>
                <p><strong>Sistem ini hanya alat bantu deteksi dini, bukan pengganti konsultasi medis profesional.</strong> Hasil diagnosis harus dikonfirmasi oleh tenaga medis yang kompeten. Segera konsultasi ke dokter jika mengalami gejala yang mengkhawatirkan atau jika kondisi memburuk.</p>
                <br>
                <p>Sistem menggunakan metode Forward Chaining dan Certainty Factor berdasarkan knowledge base medis yang telah divalidasi. Akurasi dapat bervariasi tergantung pada kelengkapan dan keakuratan input gejala.</p>
            </div>

            <!-- Footer for Print -->
            <div class="print-footer">
                <p>Dokumen ini digenerate secara otomatis oleh Sistem Pakar Deteksi Dini DBD</p>
                <p>Tanggal cetak: {{ now()->format('d F Y, H:i') }} WIB</p>
                <p>© {{ date('Y') }} Sistem Pakar DBD - Untuk keperluan medis dan edukasi</p>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
@media print {
    /* Reset dan Hide Elements */
    .no-print, 
    nav, 
    footer, 
    .sidebar,
    button:not(.print-keep),
    .bg-gray-50,
    .shadow-lg,
    .lg\:col-span-1 { 
        display: none !important; 
    }
    
    /* Body dan Layout */
    body { 
        background: white !important;
        font-family: 'Inter', 'DejaVu Sans', Arial, sans-serif !important;
        font-size: 11px !important;
        line-height: 1.5 !important;
        color: #1f2937 !important;
        margin: 0 !important;
        padding: 15px !important;
    }
    
    .print-container {
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    /* Modern Print Header */
    .print-header {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 50%, #991b1b 100%) !important;
        color: white !important;
        padding: 25px 20px !important;
        margin: -15px -15px 25px -15px !important;
        text-align: center !important;
        position: relative !important;
        overflow: hidden !important;
        border-radius: 0 !important;
    }
    
    .print-header::before {
        content: '' !important;
        position: absolute !important;
        top: -50% !important;
        right: -20% !important;
        width: 150px !important;
        height: 150px !important;
        background: rgba(255, 255, 255, 0.1) !important;
        border-radius: 50% !important;
    }
    
    .print-header h1 {
        font-size: 24px !important;
        font-weight: 700 !important;
        margin-bottom: 8px !important;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3) !important;
        letter-spacing: -0.5px !important;
        position: relative !important;
        z-index: 2 !important;
    }
    
    .print-header p {
        font-size: 12px !important;
        opacity: 0.9 !important;
        position: relative !important;
        z-index: 2 !important;
    }
    
    /* Modern Result Section */
    .print-result {
        background: white !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        margin-bottom: 20px !important;
        page-break-inside: avoid !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
        overflow: hidden !important;
    }
    
    .print-result-header {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 50%, #991b1b 100%) !important;
        color: white !important;
        padding: 20px !important;
        text-align: center !important;
        position: relative !important;
    }
    
    .print-result-header::before {
        content: '' !important;
        position: absolute !important;
        top: -50% !important;
        right: -20% !important;
        width: 80px !important;
        height: 80px !important;
        background: rgba(255, 255, 255, 0.1) !important;
        border-radius: 50% !important;
    }
    
    .print-result-header h2 {
        font-size: 20px !important;
        font-weight: 700 !important;
        margin-bottom: 8px !important;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3) !important;
        position: relative !important;
        z-index: 2 !important;
    }
    
    .print-result-body {
        padding: 20px !important;
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%) !important;
    }
    
    /* Enhanced Risk Badges */
    .print-risk-badge {
        padding: 12px 25px !important;
        border-radius: 25px !important;
        font-weight: 700 !important;
        font-size: 14px !important;
        display: inline-block !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        margin-bottom: 15px !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1) !important;
    }
    
    .print-risk-tinggi {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%) !important;
        color: #991b1b !important;
        border: 2px solid #dc2626 !important;
    }
    
    .print-risk-tinggi::after {
        content: ' 🚨' !important;
    }
    
    .print-risk-sedang {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%) !important;
        color: #92400e !important;
        border: 2px solid #f59e0b !important;
    }
    
    .print-risk-sedang::after {
        content: ' ⚠️' !important;
    }
    
    .print-risk-rendah {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%) !important;
        color: #166534 !important;
        border: 2px solid #16a34a !important;
    }
    
    .print-risk-rendah::after {
        content: ' ✅' !important;
    }
    
    /* Enhanced Warning Box */
    .print-warning {
        background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%) !important;
        border: 2px solid #dc2626 !important;
        border-radius: 10px !important;
        padding: 15px !important;
        margin: 15px 0 !important;
        page-break-inside: avoid !important;
        position: relative !important;
        overflow: hidden !important;
    }
    
    .print-warning::before {
        content: '' !important;
        position: absolute !important;
        top: -50% !important;
        right: -50% !important;
        width: 80px !important;
        height: 80px !important;
        background: rgba(220, 38, 38, 0.1) !important;
        border-radius: 50% !important;
    }
    
    .print-warning h3 {
        color: #dc2626 !important;
        font-size: 14px !important;
        margin-bottom: 10px !important;
        font-weight: 700 !important;
        position: relative !important;
        z-index: 2 !important;
    }
    
    .print-warning p {
        color: #991b1b !important;
        font-size: 11px !important;
        line-height: 1.5 !important;
        position: relative !important;
        z-index: 2 !important;
    }
    
    /* Enhanced Sections */
    .print-section {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%) !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 10px !important;
        padding: 15px !important;
        margin-bottom: 15px !important;
        page-break-inside: avoid !important;
        position: relative !important;
    }
    
    .print-section::before {
        content: '' !important;
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 4px !important;
        height: 100% !important;
        background: linear-gradient(180deg, #3b82f6 0%, #1d4ed8 100%) !important;
        border-radius: 2px !important;
    }
    
    .print-section h3 {
        color: #1f2937 !important;
        font-size: 16px !important;
        margin-bottom: 12px !important;
        padding-bottom: 6px !important;
        border-bottom: 2px solid #e2e8f0 !important;
        font-weight: 600 !important;
        position: relative !important;
        z-index: 2 !important;
    }
    
    /* Enhanced Patient Data */
    .print-patient-data {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%) !important;
        border: 2px solid #64748b !important;
        border-radius: 10px !important;
        padding: 15px !important;
        margin-bottom: 15px !important;
        position: relative !important;
        overflow: hidden !important;
    }
    
    .print-patient-data::before {
        content: '' !important;
        position: absolute !important;
        top: -50% !important;
        right: -50% !important;
        width: 80px !important;
        height: 80px !important;
        background: rgba(100, 116, 139, 0.1) !important;
        border-radius: 50% !important;
    }
    
    .print-patient-data h3 {
        color: #64748b !important;
        border-bottom: 2px solid #64748b !important;
        font-weight: 700 !important;
        position: relative !important;
        z-index: 2 !important;
    }
    
    /* Enhanced Symptoms Table */
    .print-symptoms {
        width: 100% !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
        border-radius: 8px !important;
        overflow: hidden !important;
        margin-top: 10px !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1) !important;
    }
    
    .print-symptoms th {
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%) !important;
        color: #374151 !important;
        font-weight: 700 !important;
        padding: 10px !important;
        border-bottom: 1px solid #e5e7eb !important;
        font-size: 11px !important;
    }
    
    .print-symptoms td {
        padding: 8px 10px !important;
        border-bottom: 1px solid #e5e7eb !important;
        font-size: 10px !important;
        vertical-align: middle !important;
    }
    
    .print-symptoms tr:nth-child(even) td {
        background: #f9fafb !important;
    }
    
    .print-symptoms td:last-child {
        font-family: 'Courier New', monospace !important;
        font-weight: 600 !important;
        color: #6366f1 !important;
        text-align: center !important;
    }
    
    /* Enhanced Recommendations */
    .print-recommendations {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%) !important;
        border: 2px solid #0ea5e9 !important;
        border-radius: 10px !important;
        padding: 15px !important;
        margin-bottom: 15px !important;
        position: relative !important;
        overflow: hidden !important;
    }
    
    .print-recommendations::before {
        content: '' !important;
        position: absolute !important;
        top: -50% !important;
        left: -50% !important;
        width: 80px !important;
        height: 80px !important;
        background: rgba(14, 165, 233, 0.1) !important;
        border-radius: 50% !important;
    }
    
    .print-recommendations h3 {
        color: #0ea5e9 !important;
        border-bottom: 2px solid #0ea5e9 !important;
        font-weight: 700 !important;
        position: relative !important;
        z-index: 2 !important;
    }
    
    .print-recommendations ul {
        list-style: none !important;
        padding: 0 !important;
        position: relative !important;
        z-index: 2 !important;
    }
    
    .print-recommendations li {
        padding: 6px 0 !important;
        padding-left: 20px !important;
        position: relative !important;
        color: #0c4a6e !important;
        font-weight: 500 !important;
        font-size: 11px !important;
    }
    
    .print-recommendations li:before {
        content: "✓" !important;
        position: absolute !important;
        left: 0 !important;
        color: #16a34a !important;
        font-weight: bold !important;
        background: #dcfce7 !important;
        width: 14px !important;
        height: 14px !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 8px !important;
    }
    
    /* Enhanced Disclaimer */
    .print-disclaimer {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%) !important;
        border: 2px solid #f59e0b !important;
        border-radius: 10px !important;
        padding: 15px !important;
        margin-top: 15px !important;
        page-break-inside: avoid !important;
        position: relative !important;
        overflow: hidden !important;
    }
    
    .print-disclaimer::before {
        content: '' !important;
        position: absolute !important;
        top: -50% !important;
        left: -50% !important;
        width: 80px !important;
        height: 80px !important;
        background: rgba(245, 158, 11, 0.1) !important;
        border-radius: 50% !important;
    }
    
    .print-disclaimer h3 {
        color: #f59e0b !important;
        border-bottom: 2px solid #f59e0b !important;
        font-weight: 700 !important;
        position: relative !important;
        z-index: 2 !important;
    }
    
    .print-disclaimer p {
        color: #92400e !important;
        font-size: 10px !important;
        line-height: 1.5 !important;
        position: relative !important;
        z-index: 2 !important;
        font-weight: 500 !important;
    }
    
    /* Enhanced Footer */
    .print-footer {
        margin-top: 25px !important;
        padding: 15px !important;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%) !important;
        border-radius: 10px !important;
        text-align: center !important;
        color: #64748b !important;
        font-size: 9px !important;
        border: 1px solid #e2e8f0 !important;
        position: relative !important;
    }
    
    .print-footer::before {
        content: '' !important;
        position: absolute !important;
        top: 0 !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        width: 40px !important;
        height: 3px !important;
        background: linear-gradient(90deg, #dc2626, #3b82f6) !important;
        border-radius: 2px !important;
    }
    
    /* Utility Classes */
    .print-grid {
        display: table !important;
        width: 100% !important;
        position: relative !important;
        z-index: 2 !important;
    }
    
    .print-row {
        display: table-row !important;
    }
    
    .print-cell {
        display: table-cell !important;
        padding: 6px 0 !important;
        vertical-align: top !important;
    }
    
    .print-label {
        width: 35% !important;
        font-weight: 600 !important;
        color: #4b5563 !important;
    }
    
    .print-value {
        width: 65% !important;
        color: #1f2937 !important;
        font-weight: 500 !important;
    }
    
    /* Page Breaks */
    .page-break-before {
        page-break-before: always !important;
    }
    
    .page-break-after {
        page-break-after: always !important;
    }
    
    .page-break-inside-avoid {
        page-break-inside: avoid !important;
    }
    
    /* Hide screen-only elements */
    .print\:hidden {
        display: none !important;
    }
    
    /* Show print-only elements */
    .print\:block {
        display: block !important;
    }
    
    .print\:flex {
        display: flex !important;
    }
    
    .print\:table {
        display: table !important;
    }
}

/* Print button styling for screen */
.print-button {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
    color: white !important;
    border: none !important;
    padding: 12px 24px !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
}

.print-button:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 6px 8px -1px rgba(0, 0, 0, 0.15) !important;
}

.print-button i {
    margin-right: 8px !important;
}
</style>
@endpush
@endsection