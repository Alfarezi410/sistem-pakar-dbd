@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Selamat datang, Admin! Berikut ringkasan sistem hari ini.')

@push('styles')
<style>
/* ─── STAT CARDS ─── */
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 24px; }
.stat-card {
    background: #fff; border-radius: 16px; border: 1px solid #e0e7ff;
    padding: 24px; display: flex; flex-direction: column; justify-content: space-between; gap: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,.02); transition: transform .2s, box-shadow .2s;
}
.stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.06); }
.stat-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px; }
.stat-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
.stat-badge { font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 20px; display: flex; align-items: center; gap: 4px; }
.stat-badge.up { background: #dcfce7; color: #16a34a; }
.stat-badge.down { background: #fee2e2; color: #dc2626; }
.stat-card h3 { font-size: 32px; font-weight: 800; color: #1e293b; line-height: 1; }
.stat-card p { font-size: 14px; color: #64748b; font-weight: 500; }

/* ─── GRID LAYOUT ─── */
.dash-row { display: grid; gap: 24px; margin-bottom: 24px; }
.dash-row.cols-2 { grid-template-columns: 1fr 1fr; }
.dash-row.cols-3-1 { grid-template-columns: 3fr 1fr; }
.dash-row.cols-3-2 { grid-template-columns: 3fr 2fr; }
.dash-row.cols-2-3 { grid-template-columns: 2fr 3fr; }

/* ─── MOBILE RESPONSIVE ─── */
@media (max-width: 1024px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 16px; }
    .dash-row.cols-3-2, .dash-row.cols-2-3, .dash-row.cols-3-1, .dash-row.cols-2 { grid-template-columns: 1fr; }
}
@media (max-width: 640px) {
    .stats-grid { grid-template-columns: 1fr; }
    .qa-grid { grid-template-columns: repeat(2, 1fr); }
    .card-header, .card-body { padding: 16px; }
}

/* ─── CONSULTATIONS LIST ─── */
.consult-item {
    display: flex; align-items: center; gap: 12px;
    padding: 12px 0; border-bottom: 1px solid #f1f5f9;
}
.consult-item:last-child { border-bottom: none; }
.consult-avatar {
    width: 38px; height: 38px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 15px; color: #fff; flex-shrink: 0;
}
.consult-info { flex: 1; min-width: 0; }
.consult-info p { font-size: 13.5px; font-weight: 600; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.consult-info span { font-size: 11.5px; color: #94a3b8; }
.consult-right { text-align: right; flex-shrink: 0; }
.consult-pct { font-size: 13px; font-weight: 700; color: #64748b; }

/* ─── QUICK ACTIONS ─── */
.qa-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
.qa-btn {
    display: flex; flex-direction: column; align-items: center; gap: 8px;
    padding: 16px 10px; border: 1.5px solid #e2e8f0; border-radius: 12px;
    cursor: pointer; transition: all .2s; background: #fff; text-decoration: none;
}
.qa-btn:hover { border-color: #dc2626; background: #fef2f2; transform: translateY(-2px); }
.qa-btn:hover .qa-icon { transform: scale(1.1); }
.qa-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 17px; transition: transform .2s; }
.qa-btn p { font-size: 11.5px; font-weight: 600; color: #374151; text-align: center; line-height: 1.3; }

/* ─── TABLE OVERRIDES ─── */
.rule-text { max-width: 300px; font-size: 12.5px; color: #374151; }
.rule-text strong { color: #dc2626; }
.gejala-bar-wrap { display: flex; align-items: center; gap: 8px; }
.gejala-bar { flex: 1; height: 6px; background: #f1f5f9; border-radius: 3px; overflow: hidden; }
.gejala-fill { height: 100%; border-radius: 3px; background: linear-gradient(90deg, #dc2626, #f87171); }
.gejala-num { font-size: 12px; font-weight: 700; color: #64748b; min-width: 24px; text-align: right; }

/* ─── CHART CONTAINER ─── */
.chart-wrap { position: relative; width: 100%; }

/* ─── CARDS ─── */
.card {
    background: #fff; border-radius: 16px; border: 1px solid #e0e7ff;
    box-shadow: 0 4px 12px rgba(0,0,0,.02); display: flex; flex-direction: column; overflow: hidden;
}
.card-header {
    padding: 20px 24px; border-bottom: 1px solid #f1f5f9;
    display: flex; justify-content: space-between; align-items: center;
}
.card-header h3 { font-size: 16px; font-weight: 700; color: #1e293b; display: flex; align-items: center; margin: 0; }
.card-body { padding: 20px 24px; flex: 1; }

/* ─── TABLE OVERRIDES ─── */
table { width: 100%; border-collapse: collapse; }
th { text-align: left; padding: 12px 16px; font-size: 13px; font-weight: 600; color: #64748b; border-bottom: 1px solid #e2e8f0; }
td { padding: 16px; font-size: 14px; border-bottom: 1px solid #f1f5f9; color: #334155; }
tr:last-child td { border-bottom: none; }

/* ─── DARK MODE SUPPORTS ─── */
.dark .stat-card { background: #1f2937 !important; border-color: #374151 !important; box-shadow: none !important; }
.dark .stat-card h3 { color: #f8fafc !important; }
.dark .stat-card p { color: #cbd5e1 !important; }
.dark .stat-card .stat-top span { color: #f8fafc !important; }
.dark .stat-badge.up { background: #064e3b !important; color: #34d399 !important; }
.dark .stat-badge.down { background: #7f1d1d !important; color: #f87171 !important; }

.dark .card { background: #1f2937 !important; border-color: #374151 !important; }
.dark .card-header { border-bottom-color: #374151 !important; }
.dark .card-header h3 { color: #f8fafc !important; }

.dark .consult-item { border-bottom-color: #374151 !important; }
.dark .consult-info p { color: #f8fafc !important; }
.dark .consult-info span { color: #94a3b8 !important; }
.dark .consult-pct { color: #cbd5e1 !important; }

.dark .qa-btn { background: #1f2937 !important; border-color: #374151 !important; }
.dark .qa-btn:hover { background: #374151 !important; border-color: #4b5563 !important; }
.dark .qa-btn p { color: #e2e8f0 !important; }

.dark table th { color: #94a3b8 !important; border-bottom-color: #475569 !important; }
.dark table td { border-bottom-color: #374151 !important; color: #cbd5e1 !important; }
.dark .rule-text { color: #cbd5e1 !important; }
.dark .rule-text strong { color: #f87171 !important; }

.dark .gejala-bar { background: #374151 !important; }
.dark .gejala-num { color: #cbd5e1 !important; }
.dark #chart-period { background: #374151 !important; border-color: #475569 !important; color: #f8fafc !important; }
</style>
@endpush

@section('content')

{{-- ── STAT CARDS ── --}}
<div class="stats-grid">
    @php
    $stats = [
        ['label'=>'Total Pengguna','value'=>'86','badge'=>'+50.10%','sub'=>'Growth 28%'],
        ['label'=>'Total Konsultasi','value'=>'128','badge'=>'+12%','sub'=>'Semua sesi'],
        ['label'=>'Konsultasi Baru','value'=>'24','badge'=>'Status','sub'=>'Hari ini'],
        ['label'=>'Aturan Tersimpan','value'=>'45','badge'=>'Aktif','sub'=>'Rule base'],
    ];
    @endphp

    @foreach($stats as $s)
    <div class="stat-card">
        <div class="stat-top">
            <span style="font-size: 15px; color: #1e293b; font-weight: 600;">{{ $s['label'] }}</span>
            <span class="stat-badge up" style="background:#dcfce7; color:#16a34a;">
                {{ $s['badge'] }}
            </span>
        </div>
        <div>
            <h3 style="font-size: 36px; font-weight: 700; color: #0f172a; margin: 12px 0 8px 0;">{{ $s['value'] }}</h3>
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <p style="font-size: 13px; color: #64748b;">{{ $s['sub'] }} <i class="fas fa-arrow-up text-emerald-500 text-xs ml-1"></i></p>
                <i class="fas fa-chart-bar text-teal-200 text-2xl"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- ── ROW 1: Line Chart + Donut Chart ── --}}
<div class="dash-row cols-3-2">

    {{-- Line Chart --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-chart-line text-teal-500 mr-2"></i>Tren Pengunjung Konsultasi</h3>
            <select id="chart-period" onchange="updateChart(this.value)" class="border border-gray-200 text-gray-500 rounded-md text-sm px-3 py-1 bg-white focus:outline-none focus:ring-2 focus:ring-teal-100">
                <option value="7">7 Hari Terakhir</option>
                <option value="30">30 Hari Terakhir</option>
                <option value="90">3 Bulan</option>
            </select>
        </div>
        <div class="card-body">
            <div class="chart-wrap" style="height:240px;">
                <canvas id="lineChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Donut Chart: Sebaran Area Kasus --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-map-marker-alt text-teal-500 mr-2"></i>Sebaran Area Kasus</h3>
        </div>
        <div class="card-body">
            <div class="chart-wrap" style="height:250px;">
                <canvas id="areaChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ── ROW 2: Konsultasi Terbaru ── --}}
<div class="dash-row">

    {{-- Konsultasi Terbaru --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-clipboard-list text-teal-500 mr-2"></i>Konsultasi Terbaru</h3>
            <a href="{{ route('admin.consultations') }}" class="text-xs font-semibold text-teal-600 bg-teal-50 px-3 py-1 rounded-md">Lihat Semua</a>
        </div>
        <div class="card-body" style="padding-top:8px;">
            @php
            $consultations=[
                ['R','Rizky Pratama','10 menit lalu','DBD Tinggi','danger',78,'#dc2626'],
                ['A','Amelia Sari','32 menit lalu','DBD Sedang','warning',56,'#f59e0b'],
                ['S','Sandi Kurniawan','1 jam lalu','DBD Rendah','info',23,'#3b82f6'],
                ['B','Budi Santoso','3 jam lalu','Bukan DBD','success',12,'#10b981'],
                ['D','Dewi Rahayu','5 jam lalu','DBD Tinggi','danger',85,'#dc2626'],
            ];
            $colors=['#dc2626','#f59e0b','#3b82f6','#10b981','#8b5cf6'];
            @endphp

            @foreach($consultations as $i => $c)
            <div class="consult-item">
                <div class="consult-avatar" style="background:{{ $colors[$i] }};">{{ $c[0] }}</div>
                <div class="consult-info">
                    <p>{{ $c[1] }}</p>
                    <span><i class="fas fa-clock" style="margin-right:3px;"></i>{{ $c[2] }}</span>
                </div>
                <div class="consult-right">
                    <span class="badge badge-{{ $c[4] }}" style="margin-bottom:4px;display:inline-flex;">{{ $c[3] }}</span>
                    <div class="consult-pct" style="color:{{ $c[6] }};">{{ $c[5] }}%</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ── ROW 3: Rule Table + Gejala Table ── --}}
<div class="dash-row cols-2">

    {{-- Tabel Aturan --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-code-branch text-teal-500 mr-2"></i>Aturan Terbaru</h3>
            <a href="#" class="text-xs font-semibold text-teal-600 bg-teal-50 px-3 py-1 rounded-md">Lihat Semua</a>
        </div>
        <div style="overflow-x:auto;">
            <table>
                <thead><tr>
                    <th style="width:36px;">No</th>
                    <th>Aturan (IF-THEN)</th>
                    <th>Penyakit</th>
                    <th>CF</th>
                    <th style="width:70px;">Aksi</th>
                </tr></thead>
                <tbody>
                @php
                $rules=[
                    ['IF <strong>Demam Tinggi</strong> AND <strong>Nyeri Belakang Mata</strong> AND <strong>Ruam</strong> THEN','DBD Tinggi',0.90],
                    ['IF <strong>Demam Mendadak</strong> AND <strong>Trombosit Turun</strong> THEN','DBD Sedang',0.75],
                    ['IF <strong>Mual/Muntah</strong> AND <strong>Nyeri Kepala</strong> AND <strong>Lemah</strong> THEN','DBD Rendah',0.55],
                    ['IF <strong>Demam Tinggi</strong> AND <strong>Pendarahan</strong> THEN','DBD Tinggi',0.85],
                    ['IF <strong>Ruam Kulit</strong> AND <strong>Nyeri Sendi</strong> THEN','DBD Sedang',0.70],
                ];
                @endphp
                @foreach($rules as $i=>$r)
                <tr>
                    <td style="font-weight:700;color:#94a3b8;text-align:center;">{{ $i+1 }}</td>
                    <td><div class="rule-text">{!! $r[0] !!}</div></td>
                    <td><span class="badge badge-danger">{{ $r[1] }}</span></td>
                    <td><span style="font-weight:700;color:#dc2626;">{{ $r[2] }}</span></td>
                    <td>
                        <button class="btn btn-outline btn-sm btn-icon" title="Edit"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-icon" style="background:#fef2f2;color:#dc2626;border:1px solid #fecaca;margin-left:4px;" title="Hapus"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel Gejala Populer --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-virus text-teal-500 mr-2"></i>Gejala Populer</h3>
            <a href="#" class="text-xs font-semibold text-teal-600 bg-teal-50 px-3 py-1 rounded-md">Lihat Semua</a>
        </div>
        <div style="overflow-x:auto;">
            <table>
                <thead><tr>
                    <th style="width:36px;">No</th>
                    <th>Gejala</th>
                    <th>Jumlah Dipilih</th>
                </tr></thead>
                <tbody>
                @php
                $gejala=[['Demam tinggi mendadak',112],['Nyeri kepala hebat',98],['Nyeri belakang mata',87],['Mual / Muntah',74],['Ruam kulit merah',69],['Lemah & lesu',61]];
                $max=112;
                @endphp
                @foreach($gejala as $i=>$g)
                <tr>
                    <td style="font-weight:700;color:#94a3b8;text-align:center;">{{ $i+1 }}</td>
                    <td style="font-size:13.5px;font-weight:500;">{{ $g[0] }}</td>
                    <td>
                        <div class="gejala-bar-wrap">
                            <div class="gejala-bar">
                                <div class="gejala-fill" style="width:{{ round($g[1]/$max*100) }}%;"></div>
                            </div>
                            <span class="gejala-num">{{ $g[1] }}</span>
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ─── LINE CHART ───
const lineCtx = document.getElementById('lineChart').getContext('2d');
const lineData = {
    7:  { labels:['25 Apr','26 Apr','27 Apr','28 Apr','29 Apr','30 Apr','1 Mei'], data:[8,15,11,19,14,22,24] },
    30: { labels:['Week 1','Week 2','Week 3','Week 4'], data:[52,68,74,86] },
    90: { labels:['Feb','Mar','Apr'], data:[180,210,256] },
};

let lineChart = new Chart(lineCtx, {
    type: 'line',
    data: {
        labels: lineData[7].labels,
        datasets: [{
            label: 'Konsultasi',
            data: lineData[7].data,
            borderColor: '#0ea5e9', // Sky blue matching the image
            backgroundColor: 'rgba(14, 165, 233, 0.1)',
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#0ea5e9',
            pointRadius: 4,
            pointHoverRadius: 6,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { mode: 'index', intersect: false } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 11 }, color: '#94a3b8' } },
            y: { grid: { color: 'rgba(148, 163, 184, 0.12)' }, ticks: { font: { size: 11 }, color: '#94a3b8' }, beginAtZero: true }
        }
    }
});

function updateChart(period) {
    const d = lineData[period];
    lineChart.data.labels = d.labels;
    lineChart.data.datasets[0].data = d.data;
    lineChart.update();
}

// ─── BAR CHART (SEBARAN AREA) ───
const areaCtx = document.getElementById('areaChart').getContext('2d');
const mapData = {!! isset($mapData) ? json_encode($mapData) : '[]' !!};
const mapColors = ['#0ea5e9','#10b981','#f59e0b','#8b5cf6','#ef4444', '#14b8a6', '#6366f1'];

new Chart(areaCtx, {
    type: 'bar',
    data: {
        labels: mapData.map(item => item.area),
        datasets: [{
            label: 'Kasus',
            data: mapData.map(item => item.cases),
            backgroundColor: mapData.map((_, i) => mapColors[i % mapColors.length]),
            borderRadius: 6,
            borderSkipped: false,
            barThickness: 14,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(31, 41, 55, 0.95)',
                titleColor: '#f9fafb',
                bodyColor: '#f9fafb',
                padding: 10,
                borderRadius: 8,
                callbacks: { label: ctx => ` ${ctx.raw} Kasus` }
            }
        },
        scales: {
            x: {
                grid: { color: 'rgba(148, 163, 184, 0.06)', drawBorder: false },
                ticks: { font: { size: 10 }, color: '#94a3b8', precision: 0 },
                beginAtZero: true
            },
            y: {
                grid: { display: false, drawBorder: false },
                ticks: { font: { size: 11, weight: '500' }, color: '#94a3b8' }
            }
        }
    }
});
</script>
@endpush
