<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Konsultasi DBD - {{ $consultation->created_at->format('d M Y') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #1f2937;
            background: white;
            padding: 20px;
        }
        
        /* Simplified Header */
        .header {
            background: #dc2626;
            color: white;
            padding: 30px 20px;
            margin: -20px -20px 30px -20px;
            text-align: center;
        }
        
        .header-content {
            text-align: center;
        }
        
        .header-logo {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            margin: 0 auto 15px;
            line-height: 60px;
            font-size: 24px;
            font-weight: bold;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }
        
        .header h1 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .header-subtitle {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .header-date {
            font-size: 12px;
            opacity: 0.8;
            margin-top: 5px;
        }
        
        /* Simplified Card Design */
        .consultation-info {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #dc2626;
        }
        
        .consultation-info h2 {
            color: #1f2937;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .info-grid {
            display: table;
            width: 100%;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label, .info-value {
            display: table-cell;
            padding: 5px 0;
            vertical-align: top;
        }
        
        .info-label {
            width: 30%;
            font-weight: bold;
            color: #555;
        }
        
        .info-value {
            width: 70%;
            color: #333;
        }
        
        /* Modern Result Section with Glass Effect */
        .result-section {
            margin-bottom: 30px;
            position: relative;
        }
        
        .result-header {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 50%, #991b1b 100%);
            color: white;
            padding: 25px 20px;
            border-radius: 16px 16px 0 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .result-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        .result-header h2 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .confidence-badge {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            padding: 12px 20px;
            border-radius: 25px;
            display: inline-block;
            font-weight: 600;
            font-size: 14px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .result-body {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #e2e8f0;
            border-top: none;
            padding: 25px;
            border-radius: 0 0 16px 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        /* Enhanced Risk Badges */
        .risk-level {
            text-align: center;
            margin-bottom: 25px;
        }
        
        .risk-badge {
            padding: 15px 30px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 16px;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .risk-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }
        
        .risk-tinggi {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border: 2px solid #dc2626;
        }
        
        .risk-tinggi::after {
            content: '🚨';
            margin-left: 8px;
        }
        
        .risk-sedang {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
            border: 2px solid #f59e0b;
        }
        
        .risk-sedang::after {
            content: '⚠️';
            margin-left: 8px;
        }
        
        .risk-rendah {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
            border: 2px solid #16a34a;
        }
        
        .risk-rendah::after {
            content: '✅';
            margin-left: 8px;
        }
        
        /* Enhanced Warning Box with Modern Design */
        .warning-box {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            border: 2px solid #dc2626;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.1);
        }
        
        .warning-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100px;
            height: 100px;
            background: rgba(220, 38, 38, 0.1);
            border-radius: 50%;
        }
        
        .warning-box h3 {
            color: #dc2626;
            font-size: 16px;
            margin-bottom: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
        }
        
        .warning-box p {
            color: #991b1b;
            font-size: 12px;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }
        
        /* Modern Section Design */
        .section {
            margin-bottom: 30px;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        
        .section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #3b82f6 0%, #1d4ed8 100%);
            border-radius: 2px;
        }
        
        .section h3 {
            color: #1f2937;
            font-size: 18px;
            margin-bottom: 18px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e2e8f0;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        
        .section h3::before {
            content: '📊';
            margin-right: 8px;
            font-size: 16px;
        }
        
        /* Enhanced Symptoms Table */
        .symptoms-grid {
            display: table;
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .symptom-row {
            display: table-row;
        }
        
        .symptom-row:first-child .symptom-name,
        .symptom-row:first-child .symptom-severity,
        .symptom-row:first-child .symptom-cf {
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            font-weight: 700;
            color: #374151;
        }
        
        .symptom-row:nth-child(even) .symptom-name,
        .symptom-row:nth-child(even) .symptom-severity,
        .symptom-row:nth-child(even) .symptom-cf {
            background: #f9fafb;
        }
        
        .symptom-name, .symptom-severity, .symptom-cf {
            display: table-cell;
            padding: 12px;
            vertical-align: middle;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .symptom-name {
            width: 50%;
            font-weight: 500;
            color: #374151;
        }
        
        .symptom-severity {
            width: 25%;
            text-align: center;
        }
        
        .symptom-cf {
            width: 25%;
            text-align: center;
            font-family: 'Courier New', monospace;
            font-weight: 600;
            color: #6366f1;
        }
        
        /* Enhanced Severity Badges */
        .severity-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .severity-ringan {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
            border: 1px solid #16a34a;
        }
        
        .severity-sedang {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
            border: 1px solid #f59e0b;
        }
        
        .severity-berat {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border: 1px solid #dc2626;
        }
        
        /* Enhanced Recommendations */
        .recommendations {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 2px solid #0ea5e9;
            border-radius: 12px;
            padding: 20px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(14, 165, 233, 0.1);
        }
        
        .recommendations::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 100px;
            height: 100px;
            background: rgba(14, 165, 233, 0.1);
            border-radius: 50%;
        }
        
        .recommendations h3 {
            color: #0ea5e9;
            border-bottom: 2px solid #0ea5e9;
            font-weight: 700;
            display: flex;
            align-items: center;
        }
        
        .recommendations h3::before {
            content: '💡';
            margin-right: 8px;
            font-size: 16px;
        }
        
        .recommendations ul {
            list-style: none;
            padding: 0;
            position: relative;
            z-index: 1;
        }
        
        .recommendations li {
            padding: 8px 0;
            padding-left: 25px;
            position: relative;
            color: #0c4a6e;
            font-weight: 500;
        }
        
        .recommendations li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #16a34a;
            font-weight: bold;
            font-size: 14px;
            background: #dcfce7;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
        }
        
        /* Enhanced Patient Data */
        .patient-data {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 2px solid #64748b;
            border-radius: 12px;
            padding: 20px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(100, 116, 139, 0.1);
        }
        
        .patient-data::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100px;
            height: 100px;
            background: rgba(100, 116, 139, 0.1);
            border-radius: 50%;
        }
        
        .patient-data h3 {
            color: #64748b;
            border-bottom: 2px solid #64748b;
            font-weight: 700;
            display: flex;
            align-items: center;
        }
        
        .patient-data h3::before {
            content: '👤';
            margin-right: 8px;
            font-size: 16px;
        }
        
        /* Enhanced Info Grid */
        .info-grid {
            display: table;
            width: 100%;
            position: relative;
            z-index: 1;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label, .info-value {
            display: table-cell;
            padding: 8px 0;
            vertical-align: top;
        }
        
        .info-label {
            width: 35%;
            font-weight: 600;
            color: #4b5563;
        }
        
        .info-value {
            width: 65%;
            color: #1f2937;
            font-weight: 500;
        }
        
        /* Enhanced Footer */
        .footer {
            margin-top: 50px;
            padding: 25px 20px;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 12px;
            text-align: center;
            color: #64748b;
            font-size: 10px;
            border: 1px solid #e2e8f0;
            position: relative;
        }
        
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #dc2626, #3b82f6);
            border-radius: 2px;
        }
        
        /* Enhanced Disclaimer */
        .disclaimer {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border: 2px solid #f59e0b;
            border-radius: 12px;
            padding: 20px;
            margin: 25px 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.1);
        }
        
        .disclaimer::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 100px;
            height: 100px;
            background: rgba(245, 158, 11, 0.1);
            border-radius: 50%;
        }
        
        .disclaimer h3 {
            color: #f59e0b;
            border-bottom: 2px solid #f59e0b;
            font-weight: 700;
            display: flex;
            align-items: center;
        }
        
        .disclaimer p {
            color: #92400e;
            font-size: 11px;
            line-height: 1.6;
            position: relative;
            z-index: 1;
            font-weight: 500;
        }
        
        /* Animation for floating elements */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        /* Print optimizations */
        @media print {
            body {
                font-size: 10px;
                background: white !important;
            }
            
            .header h1 {
                font-size: 22px;
            }
            
            .result-header h2 {
                font-size: 18px;
            }
            
            .section {
                page-break-inside: avoid;
            }
            
            .warning-box {
                page-break-inside: avoid;
            }
            
            .recommendations {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-content">
            <div class="header-logo">🩺</div>
            <h1>SISTEM PAKAR DETEKSI DINI DBD</h1>
            <div class="header-subtitle">Laporan Hasil Konsultasi Medis</div>
            <div class="header-date">{{ $consultation->created_at->format('d F Y, H:i') }} WIB</div>
        </div>
    </div>

    <!-- Consultation Info -->
    <div class="consultation-info">
        <h2>Informasi Konsultasi</h2>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">ID Konsultasi:</div>
                <div class="info-value">#{{ str_pad($consultation->id, 6, '0', STR_PAD_LEFT) }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Tanggal & Waktu:</div>
                <div class="info-value">{{ $consultation->created_at->format('d F Y, H:i') }} WIB</div>
            </div>
            <div class="info-row">
                <div class="info-label">Metode Analisis:</div>
                <div class="info-value">Forward Chaining & Certainty Factor</div>
            </div>
        </div>
    </div>

    <!-- Main Result -->
    <div class="result-section">
        <div class="result-header">
            <h2>{{ $consultation->diagnosis }}</h2>
            <div class="confidence-badge">
                Tingkat Keyakinan: {{ $consultation->confidence }}%
            </div>
        </div>
        <div class="result-body">
            <div class="risk-level">
                @php
                $riskClass = match($consultation->risk_level) {
                    'tinggi' => 'risk-tinggi',
                    'sedang' => 'risk-sedang', 
                    'rendah' => 'risk-rendah',
                    default => 'risk-rendah'
                };
                @endphp
                <div class="risk-badge {{ $riskClass }}">
                    Risiko {{ ucfirst($consultation->risk_level) }}
                </div>
            </div>

            @if($consultation->risk_level == 'tinggi')
            <div class="warning-box">
                <h3>⚠️ PERINGATAN PENTING</h3>
                <p>Hasil analisis menunjukkan kemungkinan tinggi terkena DBD. Segera konsultasi ke dokter atau rumah sakit terdekat untuk pemeriksaan lebih lanjut dan penanganan yang tepat. Jangan tunda untuk mendapatkan perawatan medis profesional.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Patient Data -->
    <div class="section">
        <div class="patient-data">
            <h3>Data Pasien</h3>
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Umur:</div>
                    <div class="info-value">{{ $consultation->user_data['personal_data']['age'] }} tahun</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Jenis Kelamin:</div>
                    <div class="info-value">{{ $consultation->user_data['personal_data']['gender'] == 'male' ? 'Laki-laki' : 'Perempuan' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Lama Demam:</div>
                    <div class="info-value">Hari ke-{{ $consultation->user_data['personal_data']['fever_days'] }}</div>
                </div>
                @if(!empty($consultation->user_data['personal_data']['location']))
                <div class="info-row">
                    <div class="info-label">Lokasi:</div>
                    <div class="info-value">{{ $consultation->user_data['personal_data']['location'] }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Symptoms Analysis -->
    <div class="section">
        <h3>Analisis Gejala</h3>
        <div class="symptoms-grid">
            <div class="symptom-row" style="background: #f3f4f6; font-weight: bold;">
                <div class="symptom-name">Gejala</div>
                <div class="symptom-severity">Tingkat Keparahan</div>
                <div class="symptom-cf">Nilai CF</div>
            </div>
            @php
            $symptomLabels = [
                'demam_tinggi' => 'Demam Tinggi (>38°C)',
                'sakit_kepala' => 'Sakit Kepala',
                'nyeri_otot' => 'Nyeri Otot',
                'mual_muntah' => 'Mual/Muntah',
                'ruam_kulit' => 'Ruam Kulit',
                'nyeri_perut' => 'Nyeri Perut',
                'diare' => 'Diare',
                'batuk' => 'Batuk',
                'pilek' => 'Pilek',
                'sesak_napas' => 'Sesak Napas',
                'pusing' => 'Pusing',
                'lemas' => 'Lemas/Lelah',
                'kehilangan_nafsu_makan' => 'Kehilangan Nafsu Makan',
                'nyeri_sendi' => 'Nyeri Sendi',
                'bintik_merah' => 'Bintik Merah di Kulit'
            ];
            @endphp
            
            @foreach($consultation->result['symptoms_analyzed'] ?? [] as $symptom => $severity)
            <div class="symptom-row">
                <div class="symptom-name">{{ $symptomLabels[$symptom] ?? $symptom }}</div>
                <div class="symptom-severity">
                    <span class="severity-badge severity-{{ $severity }}">
                        {{ ucfirst($severity) }}
                    </span>
                </div>
                <div class="symptom-cf">
                    {{ isset($consultation->result['cf_values'][$symptom]) ? number_format($consultation->result['cf_values'][$symptom], 3) : '-' }}
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Warning Signs -->
    @if(!empty($consultation->result['warning_signs']))
    <div class="section">
        <div class="warning-box">
            <h3>🚨 Tanda Bahaya Terdeteksi</h3>
            <p>Gejala berikut menunjukkan tanda bahaya yang memerlukan perhatian medis segera:</p>
            <ul style="margin-top: 10px; padding-left: 20px;">
                @foreach($consultation->result['warning_signs'] as $warning)
                <li style="margin: 5px 0;">• {{ $symptomLabels[$warning] ?? $warning }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <!-- Recommendations -->
    <div class="section">
        <div class="recommendations">
            <h3>Rekomendasi Tindakan</h3>
            <ul>
                @foreach($consultation->result['recommendations'] ?? [] as $recommendation)
                <li>{{ $recommendation }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Disclaimer -->
    <div class="disclaimer">
        <h3>⚠️ Disclaimer Penting</h3>
        <p><strong>Sistem ini hanya alat bantu deteksi dini, bukan pengganti konsultasi medis profesional.</strong> Hasil diagnosis harus dikonfirmasi oleh tenaga medis yang kompeten. Segera konsultasi ke dokter jika mengalami gejala yang mengkhawatirkan atau jika kondisi memburuk.</p>
        <br>
        <p>Sistem menggunakan metode Forward Chaining dan Certainty Factor berdasarkan knowledge base medis yang telah divalidasi. Akurasi dapat bervariasi tergantung pada kelengkapan dan keakuratan input gejala.</p>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini digenerate secara otomatis oleh Sistem Pakar Deteksi Dini DBD</p>
        <p>Tanggal cetak: {{ now()->format('d F Y, H:i') }} WIB</p>
        <p>© {{ date('Y') }} Sistem Pakar DBD - Untuk keperluan medis dan edukasi</p>
    </div>
</body>
</html>