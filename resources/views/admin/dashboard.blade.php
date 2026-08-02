@extends('layouts.admin')

@section('title', 'Dashboard Admin - Sistem Pakar DBD')
@section('page-title', 'DBD EXPERT SYSTEM - DETEKSI DINI')
@section('page-subtitle', 'RINGKASAN SISTEM DETEKSI DINI DBD')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<style>
    /* Premium popup overrides to match dark/light theme seamlessly */
    .leaflet-popup-content-wrapper {
        border-radius: 12px !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        border: 1px solid #f1f5f9;
        font-family: inherit;
    }
    .leaflet-popup-tip {
        background: white !important;
    }
</style>
@endpush

@section('content')
<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Konsultasi Hari Ini -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">KONSULTASI HARI INI</p>
                <p class="text-3xl font-black text-gray-900 mt-1" id="stat-today">{{ $stats['total_consultations_today'] }}</p>
                <div class="flex items-center mt-1">
                    @if($stats['today_growth'] >= 0)
                        <span class="text-green-500 text-xs font-bold flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i> {{ $stats['today_growth'] }}%
                        </span>
                    @else
                        <span class="text-red-500 text-xs font-bold flex items-center">
                            <i class="fas fa-arrow-down mr-1"></i> {{ abs($stats['today_growth']) }}%
                        </span>
                    @endif
                    <span class="text-gray-400 text-[10px] ml-1 font-medium">vs kemarin</span>
                </div>
            </div>
            <div class="bg-red-50 p-3 rounded-xl">
                <i class="fas fa-notes-medical text-red-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Kasus Risiko Tinggi -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">RISIKO TINGGI</p>
                <p class="text-3xl font-black text-gray-900 mt-1" id="stat-high-risk">{{ $stats['high_risk_cases'] }}</p>
                <div class="flex items-center mt-1">
                    <span class="bg-red-100 text-red-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">Perlu Tindakan</span>
                </div>
            </div>
            <div class="bg-orange-50 p-3 rounded-xl">
                <i class="fas fa-exclamation-circle text-orange-500 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Rata-rata Keyakinan -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">AKURASI SISTEM</p>
                <p class="text-3xl font-black text-gray-900 mt-1" id="stat-confidence">{{ $stats['average_confidence'] }}%</p>
                <div class="flex items-center mt-1">
                    <div class="w-24 bg-gray-100 rounded-full h-1.5">
                        <div class="bg-green-500 h-1.5 rounded-full" style="width: {{ $stats['average_confidence'] }}%"></div>
                    </div>
                </div>
            </div>
            <div class="bg-green-50 p-3 rounded-xl">
                <i class="fas fa-check-double text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Pengguna -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">TOTAL PENGGUNA</p>
                <p class="text-3xl font-black text-gray-900 mt-1" id="stat-users">{{ $stats['total_users'] }}</p>
                <div class="flex items-center mt-1">
                    <span class="text-gray-400 text-[10px] font-medium italic">Update terakhir: <span id="last-update">{{ $stats['last_update'] }}</span></span>
                </div>
            </div>
            <div class="bg-blue-50 p-3 rounded-xl">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Column - Charts and Activities -->
    <div class="lg:col-span-2 space-y-8">
        <!-- Trend Chart -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 id="trend-title" class="text-lg font-bold text-gray-900">TREND KONSULTASI 7 HARI TERAKHIR</h3>
                    <p id="trend-subtitle" class="text-xs text-gray-500">Visualisasi frekuensi deteksi dini harian</p>
                </div>
                <div class="bg-gray-50 p-1 rounded-lg flex space-x-1">
                    <button id="btn-trend-realtime" class="px-3 py-1 bg-white shadow-sm text-red-600 rounded-md text-xs font-bold border border-gray-100 transition-all cursor-pointer">REALTIME</button>
                    <button id="btn-trend-weekly" class="px-3 py-1 text-gray-500 rounded-md text-xs font-medium hover:bg-white transition-all cursor-pointer">WEEKLY</button>
                </div>
            </div>
            <div class="h-72">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <!-- Recent Consultations Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">AKTIVITAS TERBARU</h3>
                    <p class="text-xs text-gray-500">Daftar konsultasi yang baru saja dilakukan</p>
                </div>
                <a href="{{ route('admin.consultations') }}" class="text-red-600 text-xs font-bold hover:underline">LIHAT SEMUA <i class="fas fa-chevron-right ml-1"></i></a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest">PASIEN</th>
                            <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest">GEJALA</th>
                            <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest">DIAGNOSA</th>
                            <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest">AKURASI</th>
                            <th class="px-6 py-4 text-center text-[10px] font-bold text-gray-400 uppercase tracking-widest">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100" id="recent-table-body">
                        @foreach($recentConsultations as $consultation)
                        <tr class="hover:bg-gray-50/50 transition-all">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center font-bold text-xs mr-3">
                                        {{ substr($consultation['patient_name'], 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-900">{{ $consultation['patient_name'] }}</div>
                                        <div class="text-[10px] text-gray-400 font-medium">{{ $consultation['date'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-gray-600 truncate max-w-[150px]">{{ $consultation['main_symptoms'] }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                $badgeClass = match($consultation['risk_level']) {
                                    'tinggi' => 'bg-red-50 text-red-700 border-red-100',
                                    'sedang' => 'bg-yellow-50 text-yellow-700 border-yellow-100', 
                                    'rendah' => 'bg-green-50 text-green-700 border-green-100',
                                    default => 'bg-gray-50 text-gray-700 border-gray-100'
                                };
                                @endphp
                                <span class="px-2 py-1 text-[10px] font-bold rounded-md border {{ $badgeClass }}">
                                    {{ strtoupper($consultation['diagnosis']) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <span class="text-xs font-bold text-gray-700 mr-2">{{ $consultation['confidence'] }}%</span>
                                    <div class="w-12 bg-gray-100 rounded-full h-1">
                                        <div class="bg-red-500 h-1 rounded-full" style="width: {{ $consultation['confidence'] }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap text-sm text-gray-500">
                                <a href="{{ route('consultation.result', $consultation['id']) }}" class="text-gray-400 hover:text-red-600 transition-all">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column - Map and Education -->
    <div class="space-y-8">
        <!-- Area Stats -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-4 uppercase tracking-tighter">Sebaran Area Kasus</h3>
            <div class="space-y-4">
                @php
                    $totalCases = collect($mapData)->sum('cases') ?: 1;
                @endphp
                @foreach($mapData as $area)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-2 h-2 rounded-full bg-red-500 mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">{{ $area['area'] }}</span>
                    </div>
                    <span class="text-sm font-bold text-gray-900">{{ $area['cases'] }} <span class="text-[10px] text-gray-400 font-normal">Kasus</span></span>
                </div>
                <div class="w-full bg-gray-50 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-red-500 h-1.5 rounded-full" style="width: {{ ($area['cases'] / $totalCases) * 100 }}%"></div>
                </div>
                @endforeach
            </div>
            <div class="mt-6 pt-6 border-t border-gray-50 text-center">
                <button class="text-xs font-bold text-red-600 hover:underline uppercase tracking-widest">Buka Peta Interaktif</button>
            </div>
        </div>

        <!-- Interactive Map Modal -->
        <div id="mapModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background Overlay -->
                <div id="mapModalOverlay" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

                <!-- Center modal content -->
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <!-- Header -->
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900" id="modal-title">Peta Sebaran Kasus DBD</h3>
                            <p class="text-xs text-gray-500">Visualisasi geografis sebaran kasus DBD berdasarkan data konsultasi</p>
                        </div>
                        <button type="button" id="closeMapModal" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                            <span class="sr-only">Close</span>
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="bg-white px-6 py-6">
                        <div id="interactiveMap" style="height: 450px;" class="rounded-xl border border-gray-100 overflow-hidden shadow-inner"></div>
                    </div>

                    <!-- Footer -->
                    <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse border-t border-gray-100">
                        <button type="button" id="closeMapModalBtn" class="w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Status -->
        <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl p-6 shadow-xl text-white">
            <div class="flex items-center mb-4">
                <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse mr-2"></div>
                <span class="text-[10px] font-bold uppercase tracking-widest text-green-400">System Online</span>
            </div>
            <h3 class="text-xl font-black mb-2 italic">EXPERT SYSTEM ENGINE</h3>
            <p class="text-xs text-gray-400 mb-6 leading-relaxed">Sistem pakar menggunakan algoritma Certainty Factor untuk akurasi diagnosa DBD yang lebih tinggi dan realtime.</p>
            
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white/10 p-3 rounded-xl backdrop-blur-md">
                    <p class="text-[10px] text-gray-400 font-bold uppercase">Rules</p>
                    <p class="text-lg font-black">24 Active</p>
                </div>
                <div class="bg-white/10 p-3 rounded-xl backdrop-blur-md">
                    <p class="text-[10px] text-gray-400 font-bold uppercase">Uptime</p>
                    <p class="text-lg font-black">99.9%</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Trend Chart
const ctx = document.getElementById('trendChart').getContext('2d');
let trendChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($trendData['labels']) !!},
        datasets: [{
            label: 'Konsultasi',
            data: {!! json_encode($trendData['data']) !!},
            borderColor: '#ef4444',
            backgroundColor: 'rgba(239, 68, 68, 0.05)',
            borderWidth: 4,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#ffffff',
            pointBorderColor: '#ef4444',
            pointBorderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { display: false },
                ticks: { font: { size: 10 }, color: '#9ca3af' }
            },
            x: {
                grid: { display: false },
                ticks: { font: { size: 10, weight: 'bold' }, color: '#9ca3af' }
            }
        }
    }
});

let currentTrendType = 'realtime';

// Polling for realtime updates
function updateDashboard() {
    fetch('{{ route("admin.dashboard") }}?type=' + currentTrendType, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        // Update Stats
        document.getElementById('stat-today').innerText = data.stats.total_consultations_today;
        document.getElementById('stat-high-risk').innerText = data.stats.high_risk_cases;
        document.getElementById('stat-confidence').innerText = data.stats.average_confidence + '%';
        document.getElementById('stat-users').innerText = data.stats.total_users;
        document.getElementById('last-update').innerText = data.stats.last_update;

        // Update Table
        const tableBody = document.getElementById('recent-table-body');
        tableBody.innerHTML = data.recentConsultations.map(c => `
            <tr class="hover:bg-gray-50/50 transition-all">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center font-bold text-xs mr-3">
                            ${c.patient_name.charAt(0)}
                        </div>
                        <div>
                            <div class="text-sm font-bold text-gray-900">${c.patient_name}</div>
                            <div class="text-[10px] text-gray-400 font-medium">${c.date}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="text-xs text-gray-600 truncate max-w-[150px]">${c.main_symptoms}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-[10px] font-bold rounded-md border ${getBadgeClass(c.risk_level)}">
                        ${c.diagnosis.toUpperCase()}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <span class="text-xs font-bold text-gray-700 mr-2">${c.confidence}%</span>
                        <div class="w-12 bg-gray-100 rounded-full h-1">
                            <div class="bg-red-500 h-1 rounded-full" style="width: ${c.confidence}%"></div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-center whitespace-nowrap text-sm text-gray-500">
                    <a href="/konsultasi/hasil/${c.id}" class="text-gray-400 hover:text-red-600 transition-all">
                        <i class="fas fa-external-link-alt"></i>
                    </a>
                </td>
            </tr>
        `).join('');

        // Update Chart
        trendChart.data.labels = data.trendData.labels;
        trendChart.data.datasets[0].data = data.trendData.data;
        trendChart.update();
    });
}

function getBadgeClass(risk) {
    switch(risk) {
        case 'tinggi': return 'bg-red-50 text-red-700 border-red-100';
        case 'sedang': return 'bg-yellow-50 text-yellow-700 border-yellow-100';
        case 'rendah': return 'bg-green-50 text-green-700 border-green-100';
        default: return 'bg-gray-50 text-gray-700 border-gray-100';
    }
}

// Poll every 30 seconds
setInterval(updateDashboard, 30000);

// Trend type buttons action
const btnRealtime = document.getElementById('btn-trend-realtime');
const btnWeekly = document.getElementById('btn-trend-weekly');

function setTrendType(type) {
    currentTrendType = type;
    
    const activeClasses = ['bg-white', 'shadow-sm', 'text-red-600', 'font-bold', 'border', 'border-gray-100'];
    const inactiveClasses = ['text-gray-500', 'font-medium'];

    if (type === 'weekly') {
        btnWeekly.classList.add(...activeClasses);
        btnWeekly.classList.remove(...inactiveClasses);
        btnWeekly.classList.remove('hover:bg-white');
        
        btnRealtime.classList.remove(...activeClasses);
        btnRealtime.classList.add(...inactiveClasses);
        btnRealtime.classList.add('hover:bg-white');
        
        document.getElementById('trend-title').innerText = 'TREND KONSULTASI MINGGUAN';
        document.getElementById('trend-subtitle').innerText = 'Visualisasi frekuensi deteksi dini per minggu';
    } else {
        btnRealtime.classList.add(...activeClasses);
        btnRealtime.classList.remove(...inactiveClasses);
        btnRealtime.classList.remove('hover:bg-white');
        
        btnWeekly.classList.remove(...activeClasses);
        btnWeekly.classList.add(...inactiveClasses);
        btnWeekly.classList.add('hover:bg-white');
        
        document.getElementById('trend-title').innerText = 'TREND KONSULTASI 7 HARI TERAKHIR';
        document.getElementById('trend-subtitle').innerText = 'Visualisasi frekuensi deteksi dini harian';
    }
    
    updateDashboard();
}

if (btnRealtime) btnRealtime.addEventListener('click', () => setTrendType('realtime'));
if (btnWeekly) btnWeekly.addEventListener('click', () => setTrendType('weekly'));
</script>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    let mapInstance = null;

    document.addEventListener('DOMContentLoaded', function() {
        const mapModal = document.getElementById('mapModal');
        const openMapBtn = document.querySelector('button.text-red-600.hover\\:underline'); // Buka Peta button
        const closeMapModal = document.getElementById('closeMapModal');
        const closeMapModalBtn = document.getElementById('closeMapModalBtn');
        const mapModalOverlay = document.getElementById('mapModalOverlay');

        function showModal() {
            mapModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Lock scrolling
            
            // Wait for modal transition then init map
            setTimeout(() => {
                initMap();
            }, 150);
        }

        function hideModal() {
            mapModal.classList.add('hidden');
            document.body.style.overflow = ''; // Unlock scrolling
        }

        if (openMapBtn) {
            openMapBtn.addEventListener('click', showModal);
        }
        
        [closeMapModal, closeMapModalBtn, mapModalOverlay].forEach(btn => {
            if (btn) btn.addEventListener('click', hideModal);
        });

        function initMap() {
            if (mapInstance) {
                mapInstance.invalidateSize();
                return;
            }

            // Centralized zoom over Indonesia
            mapInstance = L.map('interactiveMap').setView([-2.5489, 118.0149], 5);

            // Sleek tile layer matching modern dashboard aesthetic (CartoDB Positron)
            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
                subdomains: 'abcd',
                maxZoom: 20
            }).addTo(mapInstance);

            // Fetch dynamic mapData from PHP
            const mapLocations = {!! json_encode($mapData) !!};

            mapLocations.forEach(loc => {
                if (loc.lat && loc.lng) {
                    // Create beautiful red marker pulse style
                    const marker = L.circleMarker([loc.lat, loc.lng], {
                        color: '#ef4444',
                        fillColor: '#ef4444',
                        fillOpacity: 0.5,
                        radius: Math.min(18, 8 + loc.cases * 0.5) // size fits count
                    }).addTo(mapInstance);

                    marker.bindPopup(`
                        <div style="font-family: inherit; padding: 4px;">
                            <h4 style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 2px;">${loc.area}</h4>
                            <p style="font-weight: 600; color: #ef4444; font-size: 12px; margin: 0;"><i class="fas fa-exclamation-triangle mr-1"></i>${loc.cases} Kasus DBD</p>
                        </div>
                    `);
                }
            });
        }
    });
</script>
@endpush