@extends('layouts.admin')

@section('title', 'Manajemen Konsultasi - Admin Dashboard')
@section('page-title', 'MANAJEMEN KONSULTASI')
@section('page-subtitle', 'Kelola dan Monitor Semua Konsultasi DBD')

@section('content')
<!-- Filter and Search -->
<div class="bg-white rounded-lg p-6 card-shadow mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
        <div class="flex flex-col md:flex-row md:items-center space-y-4 md:space-y-0 md:space-x-4">
            <!-- Search -->
            <div class="relative">
                <input type="text" 
                       id="search-input"
                       placeholder="Cari konsultasi..." 
                       class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            
            <!-- Filter by Risk Level -->
            <select id="risk-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                <option value="">Semua Tingkat Risiko</option>
                <option value="tinggi">Risiko Tinggi</option>
                <option value="sedang">Risiko Sedang</option>
                <option value="rendah">Risiko Rendah</option>
            </select>
            
            <!-- Filter by Date -->
            <input type="date" 
                   id="date-filter"
                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
        </div>
        
        <div>
            <button onclick="exportConsultationsToExcel()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors w-full md:w-auto">
                <i class="fas fa-download mr-2"></i>
                Export Excel
            </button>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg p-6 card-shadow">
        <div class="flex items-center">
            <div class="bg-blue-100 p-3 rounded-full mr-4">
                <i class="fas fa-clipboard-list text-blue-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Total Konsultasi</p>
                <p class="text-2xl font-bold text-gray-900">{{ $consultations->total() }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg p-6 card-shadow">
        <div class="flex items-center">
            <div class="bg-red-100 p-3 rounded-full mr-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Risiko Tinggi</p>
                <p class="text-2xl font-bold text-red-600">{{ $consultations->where('result->risk_level', 'tinggi')->count() }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg p-6 card-shadow">
        <div class="flex items-center">
            <div class="bg-yellow-100 p-3 rounded-full mr-4">
                <i class="fas fa-exclamation-circle text-yellow-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Risiko Sedang</p>
                <p class="text-2xl font-bold text-yellow-600">{{ $consultations->where('result->risk_level', 'sedang')->count() }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg p-6 card-shadow">
        <div class="flex items-center">
            <div class="bg-green-100 p-3 rounded-full mr-4">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Risiko Rendah</p>
                <p class="text-2xl font-bold text-green-600">{{ $consultations->where('result->risk_level', 'rendah')->count() }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Consultations Table -->
<div class="bg-white rounded-lg card-shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Daftar Konsultasi</h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        ID
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Tanggal & Waktu
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Data Pasien
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Gejala Utama
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Diagnosis
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Keyakinan
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($consultations as $consultation)
                <tr class="hover:bg-gray-50 consultation-row"
                    data-id="#{{ str_pad($consultation->id, 4, '0', STR_PAD_LEFT) }}"
                    data-name="{{ strtolower($consultation->user ? $consultation->user->name : ($consultation->user_data['personal_data']['name'] ?? 'Pasien Anonim')) }}"
                    data-risk="{{ strtolower($consultation->risk_level) }}"
                    data-date="{{ $consultation->created_at->format('Y-m-d') }}"
                    data-diagnosis="{{ strtolower($consultation->diagnosis) }}">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        #{{ str_pad($consultation->id, 4, '0', STR_PAD_LEFT) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <div>
                            <div class="font-medium">{{ $consultation->created_at->format('d M Y') }}</div>
                            <div class="text-xs text-gray-400">{{ $consultation->created_at->format('H:i') }} WIB</div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        <div>
                            <div class="font-medium">
                                {{ $consultation->user ? $consultation->user->name : ($consultation->user_data['personal_data']['name'] ?? 'Pasien Anonim') }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $consultation->user_data['personal_data']['gender'] == 'male' ? 'L' : 'P' }}, 
                                {{ $consultation->user_data['personal_data']['age'] }} tahun
                            </div>
                            <div class="text-xs text-gray-500">
                                Demam hari ke-{{ $consultation->user_data['personal_data']['fever_days'] }}
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        @php
                        $symptoms = array_keys($consultation->user_data['symptoms'] ?? []);
                        $mainSymptoms = array_slice($symptoms, 0, 2);
                        $symptomLabels = [
                            'demam_tinggi' => 'Demam Tinggi',
                            'sakit_kepala' => 'Sakit Kepala',
                            'nyeri_otot' => 'Nyeri Otot',
                            'mual_muntah' => 'Mual/Muntah',
                            'ruam_kulit' => 'Ruam Kulit',
                        ];
                        @endphp
                        <div class="space-y-1">
                            @foreach($mainSymptoms as $symptom)
                            <div class="text-xs bg-gray-100 px-2 py-1 rounded">
                                {{ $symptomLabels[$symptom] ?? $symptom }}
                            </div>
                            @endforeach
                            @if(count($symptoms) > 2)
                            <div class="text-xs text-gray-400">+{{ count($symptoms) - 2 }} lainnya</div>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                        $badgeClass = match($consultation->risk_level) {
                            'tinggi' => 'bg-red-100 text-red-800',
                            'sedang' => 'bg-yellow-100 text-yellow-800',
                            'rendah' => 'bg-green-100 text-green-800',
                            default => 'bg-gray-100 text-gray-800'
                        };
                        @endphp
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $badgeClass }}">
                            {{ $consultation->diagnosis }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        <div class="flex items-center">
                            <div class="text-sm font-medium">{{ $consultation->confidence }}%</div>
                            <div class="ml-2 w-16 bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $consultation->confidence }}%"></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                        $statusClass = match($consultation->risk_level) {
                            'tinggi' => 'bg-red-100 text-red-800',
                            'sedang' => 'bg-yellow-100 text-yellow-800',
                            'rendah' => 'bg-green-100 text-green-800',
                            default => 'bg-gray-100 text-gray-800'
                        };
                        $statusText = match($consultation->risk_level) {
                            'tinggi' => 'Perlu Perhatian',
                            'sedang' => 'Monitoring',
                            'rendah' => 'Normal',
                            default => 'Unknown'
                        };
                        @endphp
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $statusClass }}">
                            {{ $statusText }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="{{ route('consultation.result', $consultation->id) }}" 
                               class="text-blue-600 hover:text-blue-900" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('consultation.download', $consultation->id) }}" 
                               class="text-green-600 hover:text-green-900" title="Download PDF">
                                <i class="fas fa-download"></i>
                            </a>
                            <button class="text-red-600 hover:text-red-900" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-clipboard-list text-4xl text-gray-300 mb-4"></i>
                        <p class="text-lg font-medium">Belum ada konsultasi</p>
                        <p class="text-sm">Konsultasi akan muncul di sini setelah pengguna melakukan konsultasi</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($consultations->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $consultations->links() }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function exportConsultationsToExcel() {
    const table = document.querySelector('table');
    if (!table) return;

    let csvContent = "sep=,\n"; // Pro-tip: Forces Excel to use comma separator
    
    // Header
    csvContent += "ID,Tanggal & Waktu,Nama Pasien,Gender,Umur,Demam Hari Ke,Diagnosis,Keyakinan,Status\n";
    
    // Rows
    const rows = table.querySelectorAll('tbody tr.consultation-row');
    rows.forEach(row => {
        if (row.style.display === 'none') return; // Skip filtered rows!
        const cols = row.querySelectorAll('td');
        if (cols.length >= 7) {
            const id = cols[0].innerText.trim();
            
            // Date parsing
            const dateText = cols[1].innerText.trim().replace(/\n/g, ' ');
            
            // Patient details parsing
            const patientLines = cols[2].innerText.trim().split('\n');
            const patientName = patientLines[0] ? patientLines[0].trim() : 'Pasien Anonim';
            
            let gender = '';
            let age = '';
            let feverDays = '';
            
            if (patientLines[1]) {
                const patientMeta = patientLines[1].trim().split(',');
                gender = patientMeta[0] ? (patientMeta[0].trim() === 'L' ? 'Laki-laki' : 'Perempuan') : '';
                age = patientMeta[1] ? patientMeta[1].trim() : '';
            }
            
            if (patientLines[2]) {
                feverDays = patientLines[2].replace('Demam hari ke-', '').trim();
            }
            
            const diagnosis = cols[4].innerText.trim();
            const confidence = cols[5].innerText.trim().split('%')[0] + '%';
            const status = cols[6].innerText.trim();
            
            csvContent += `"${id}","${dateText}","${patientName}","${gender}","${age}","${feverDays}","${diagnosis}","${confidence}","${status}"\n`;
        }
    });

    // Create download link
    const blob = new Blob([new Uint8Array([0xEF, 0xBB, 0xBF]), csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement("a");
    const url = URL.createObjectURL(blob);
    link.setAttribute("href", url);
    link.setAttribute("download", "Laporan_Daftar_Konsultasi_" + new Date().toISOString().slice(0,10) + ".csv");
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Client-side Filtering Script
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-input');
    const riskFilter = document.getElementById('risk-filter');
    const dateFilter = document.getElementById('date-filter');
    const rows = document.querySelectorAll('.consultation-row');

    function filterTable() {
        const query = searchInput.value.toLowerCase().trim();
        const risk = riskFilter.value.toLowerCase().trim();
        const date = dateFilter.value; // YYYY-MM-DD

        rows.forEach(row => {
            const rowId = row.getAttribute('data-id').toLowerCase();
            const rowName = row.getAttribute('data-name');
            const rowRisk = row.getAttribute('data-risk');
            const rowDate = row.getAttribute('data-date');
            const rowDiagnosis = row.getAttribute('data-diagnosis');

            const matchesSearch = !query || 
                                  rowId.includes(query) || 
                                  rowName.includes(query) || 
                                  rowDiagnosis.includes(query);
            
            const matchesRisk = !risk || rowRisk === risk;
            const matchesDate = !date || rowDate === date;

            if (matchesSearch && matchesRisk && matchesDate) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });

        // Show "no results" row if all hidden
        const visibleRows = Array.from(rows).filter(r => r.style.display !== 'none');
        let noResultsRow = document.getElementById('no-results-row');
        if (visibleRows.length === 0) {
            if (!noResultsRow) {
                const tbody = document.querySelector('tbody');
                noResultsRow = document.createElement('tr');
                noResultsRow.id = 'no-results-row';
                noResultsRow.innerHTML = `
                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-search text-4xl text-gray-300 mb-4"></i>
                        <p class="text-lg font-medium">Tidak ada hasil ditemukan</p>
                        <p class="text-sm">Silakan sesuaikan filter atau pencarian Anda.</p>
                    </td>
                `;
                tbody.appendChild(noResultsRow);
            }
        } else if (noResultsRow) {
            noResultsRow.remove();
        }
    }

    if (searchInput) searchInput.addEventListener('input', filterTable);
    if (riskFilter) riskFilter.addEventListener('change', filterTable);
    if (dateFilter) dateFilter.addEventListener('change', filterTable);
});
</script>
@endpush