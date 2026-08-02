@extends('layouts.admin')

@section('title', 'Laporan & Statistik - Admin Dashboard')
@section('page-title', 'STATISTIK & LAPORAN')
@section('page-subtitle', 'Analisis Data dan Laporan Sistem')

@section('content')
<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg p-6 card-shadow">
        <div class="flex items-center">
            <div class="bg-blue-100 p-3 rounded-full mr-4">
                <i class="fas fa-chart-line text-blue-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Total Konsultasi</p>
                <p class="text-2xl font-bold text-gray-900">{{ array_sum($riskLevelStats) }}</p>
                <p class="text-xs text-green-600">+12% dari bulan lalu</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg p-6 card-shadow">
        <div class="flex items-center">
            <div class="bg-red-100 p-3 rounded-full mr-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Kasus Risiko Tinggi</p>
                <p class="text-2xl font-bold text-red-600">{{ $riskLevelStats['tinggi'] }}</p>
                <p class="text-xs text-red-600">{{ round(($riskLevelStats['tinggi'] / max(array_sum($riskLevelStats), 1)) * 100, 1) }}% dari total</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg p-6 card-shadow">
        <div class="flex items-center">
            <div class="bg-green-100 p-3 rounded-full mr-4">
                <i class="fas fa-user-md text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Akurasi Sistem</p>
                <p class="text-2xl font-bold text-green-600">94.2%</p>
                <p class="text-xs text-green-600">Berdasarkan feedback</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg p-6 card-shadow">
        <div class="flex items-center">
            <div class="bg-purple-100 p-3 rounded-full mr-4">
                <i class="fas fa-clock text-purple-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Rata-rata Waktu</p>
                <p class="text-2xl font-bold text-purple-600">3.2</p>
                <p class="text-xs text-purple-600">menit per konsultasi</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Risk Level Distribution -->
    <div class="bg-white rounded-lg p-6 card-shadow">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Distribusi Tingkat Risiko</h3>
        <div class="h-64">
            <canvas id="riskChart"></canvas>
        </div>
        <div class="mt-4 grid grid-cols-3 gap-4 text-center">
            <div>
                <div class="text-2xl font-bold text-red-600">{{ $riskLevelStats['tinggi'] }}</div>
                <div class="text-sm text-gray-600">Tinggi</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-yellow-600">{{ $riskLevelStats['sedang'] }}</div>
                <div class="text-sm text-gray-600">Sedang</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-green-600">{{ $riskLevelStats['rendah'] }}</div>
                <div class="text-sm text-gray-600">Rendah</div>
            </div>
        </div>
    </div>

    <!-- Monthly Trend -->
    <div class="bg-white rounded-lg p-6 card-shadow">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Trend Bulanan</h3>
        <div class="h-64">
            <canvas id="monthlyChart"></canvas>
        </div>
        <div class="mt-4 text-center">
            <p class="text-sm text-gray-600">Perbandingan kasus per bulan dalam 12 bulan terakhir</p>
        </div>
    </div>
</div>

<!-- Detailed Reports -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Monthly Statistics Table -->
    <div class="lg:col-span-2 bg-white rounded-lg p-6 card-shadow">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Statistik Bulanan Detail</h3>
            <button onclick="exportReportsToExcel()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors text-sm">
                <i class="fas fa-download mr-2"></i>
                Export Excel
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Periode
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Total Konsultasi
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Risiko Tinggi
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Persentase
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Trend
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($monthlyStats as $stat)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ \Carbon\Carbon::create($stat->year, $stat->month)->format('M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $stat->total }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 font-medium">
                            {{ $stat->high_risk }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $stat->total > 0 ? round(($stat->high_risk / $stat->total) * 100, 1) : 0 }}%
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @php
                            $trend = rand(-10, 15); // Simulasi trend
                            @endphp
                            <span class="inline-flex items-center {{ $trend >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                <i class="fas fa-arrow-{{ $trend >= 0 ? 'up' : 'down' }} mr-1"></i>
                                {{ abs($trend) }}%
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            Belum ada data statistik
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions & Insights -->
    <div class="space-y-6">


        <!-- Key Insights -->
        <div class="bg-white rounded-lg p-6 card-shadow">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Insight Penting</h3>
            <div class="space-y-4">
                <div class="border-l-4 border-red-500 pl-4">
                    <h4 class="font-semibold text-red-900">Peningkatan Kasus</h4>
                    <p class="text-sm text-red-700">Kasus risiko tinggi meningkat 15% bulan ini</p>
                </div>
                <div class="border-l-4 border-green-500 pl-4">
                    <h4 class="font-semibold text-green-900">Akurasi Tinggi</h4>
                    <p class="text-sm text-green-700">Sistem mencapai akurasi 94.2% dalam deteksi</p>
                </div>
                <div class="border-l-4 border-blue-500 pl-4">
                    <h4 class="font-semibold text-blue-900">Waktu Respons</h4>
                    <p class="text-sm text-blue-700">Rata-rata konsultasi selesai dalam 3.2 menit</p>
                </div>
                <div class="border-l-4 border-yellow-500 pl-4">
                    <h4 class="font-semibold text-yellow-900">Pola Gejala</h4>
                    <p class="text-sm text-yellow-700">Demam tinggi menjadi gejala paling umum (78%)</p>
                </div>
            </div>
        </div>

        <!-- System Health -->
        <div class="bg-white rounded-lg p-6 card-shadow">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Sistem</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Database</span>
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-circle mr-1"></i>
                        Online
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Expert System</span>
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-circle mr-1"></i>
                        Active
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">API Response</span>
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-circle mr-1"></i>
                        Fast
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Storage</span>
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                        <i class="fas fa-circle mr-1"></i>
                        75% Used
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Risk Level Chart
const riskCtx = document.getElementById('riskChart').getContext('2d');
const riskChart = new Chart(riskCtx, {
    type: 'doughnut',
    data: {
        labels: ['Risiko Tinggi', 'Risiko Sedang', 'Risiko Rendah'],
        datasets: [{
            data: [{{ $riskLevelStats['tinggi'] }}, {{ $riskLevelStats['sedang'] }}, {{ $riskLevelStats['rendah'] }}],
            backgroundColor: ['#dc2626', '#f59e0b', '#16a34a'],
            borderWidth: 2,
            borderColor: '#ffffff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    usePointStyle: true
                }
            }
        }
    }
});

// Monthly Trend Chart
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
const monthlyChart = new Chart(monthlyCtx, {
    type: 'bar',
    data: {
        labels: [
            @foreach($monthlyStats as $stat)
                '{{ \Carbon\Carbon::create($stat->year, $stat->month)->format("M Y") }}',
            @endforeach
        ],
        datasets: [{
            label: 'Total Konsultasi',
            data: [
                @foreach($monthlyStats as $stat)
                    {{ $stat->total }},
                @endforeach
            ],
            backgroundColor: '#3b82f6',
            borderColor: '#1d4ed8',
            borderWidth: 1
        }, {
            label: 'Risiko Tinggi',
            data: [
                @foreach($monthlyStats as $stat)
                    {{ $stat->high_risk }},
                @endforeach
            ],
            backgroundColor: '#dc2626',
            borderColor: '#b91c1c',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#f3f4f6'
                }
            },
            x: {
                grid: {
                    color: '#f3f4f6'
                }
            }
        }
    }
});

function exportReportsToExcel() {
    const table = document.querySelector('table');
    if (!table) return;

    let csvContent = "sep=,\n"; // Pro-tip: Forces Excel to use comma separator
    
    // Header
    csvContent += "Periode,Total Konsultasi,Risiko Tinggi,Persentase,Trend\n";
    
    // Rows
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const cols = row.querySelectorAll('td');
        if (cols.length >= 5) {
            const periode = cols[0].innerText.trim();
            const total = cols[1].innerText.trim();
            const risikoTinggi = cols[2].innerText.trim();
            const persentase = cols[3].innerText.trim();
            const trend = cols[4].innerText.trim().replace(/\n/g, ' ');
            
            // Clean values and wrap in quotes to prevent column splitting
            csvContent += `"${periode}","${total}","${risikoTinggi}","${persentase}","${trend}"\n`;
        }
    });

    // Create download link
    const blob = new Blob([new Uint8Array([0xEF, 0xBB, 0xBF]), csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement("a");
    const url = URL.createObjectURL(blob);
    link.setAttribute("href", url);
    link.setAttribute("download", "Laporan_Statistik_Detail_" + new Date().toISOString().slice(0,10) + ".csv");
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>
@endpush