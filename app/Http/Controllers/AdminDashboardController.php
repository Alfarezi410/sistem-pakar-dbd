<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{

    public function index()
    {
        // Statistik Dashboard
        $stats = $this->getDashboardStats();
        
        // Aktivitas Konsultasi Terbaru
        $recentConsultations = $this->getRecentConsultations();
        
        // Data untuk grafik trend kasus
        $type = request()->query('type', 'realtime');
        $trendData = $this->getTrendData($type);
        
        // Gejala paling sering
        $commonSymptoms = $this->getCommonSymptoms();
        
        // Data peta sebaran kasus
        $mapData = $this->getMapData();

        // Check if AJAX request for "realtime" updates
        if (request()->ajax()) {
            return response()->json([
                'stats' => $stats,
                'recentConsultations' => $recentConsultations,
                'trendData' => $trendData,
            ]);
        }

        return view('admin.dashboard', compact(
            'stats', 
            'recentConsultations', 
            'trendData', 
            'commonSymptoms', 
            'mapData'
        ));
    }

    private function getDashboardStats()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        
        $avgConfidence = Consultation::whereNotNull('result')
            ->get()
            ->avg(function ($consultation) {
                return $consultation->result['confidence'] ?? 0;
            });
        
        // Calculate growth
        $yesterdayCount = Consultation::whereDate('created_at', Carbon::yesterday())->count();
        $todayCount = Consultation::whereDate('created_at', $today)->count();
        $growth = $yesterdayCount > 0 ? (($todayCount - $yesterdayCount) / $yesterdayCount) * 100 : 0;
        
        return [
            'total_consultations_today' => $todayCount,
            'today_growth' => round($growth, 1),
            'high_risk_cases' => Consultation::whereJsonContains('result->risk_level', 'tinggi')->count(),
            'average_confidence' => round($avgConfidence ?? 0),
            'total_users' => User::where('role', 'user')->count(),
            'monthly_consultations' => Consultation::where('created_at', '>=', $thisMonth)->count(),
            'last_update' => Carbon::now()->format('H:i:s'),
        ];
    }

    private function getRecentConsultations()
    {
        return Consultation::with('user')->latest()
            ->take(10)
            ->get()
            ->map(function ($consultation) {
                return [
                    'id' => $consultation->id,
                    'date' => $consultation->created_at->format('d/m/Y H:i'),
                    'patient_name' => $consultation->user ? $consultation->user->name : ($consultation->user_data['personal_data']['name'] ?? 'Guest'),
                    'main_symptoms' => $this->getMainSymptoms($consultation),
                    'diagnosis' => $consultation->diagnosis,
                    'confidence' => $consultation->confidence,
                    'risk_level' => $consultation->risk_level,
                    'action' => $this->getRecommendedAction($consultation->risk_level),
                ];
            });
    }

    private function getTrendData($type = 'realtime')
    {
        $labels = [];
        $data = [];
        
        if ($type === 'weekly') {
            // Get last 4 weeks trend data
            for ($i = 3; $i >= 0; $i--) {
                $startOfWeek = Carbon::now()->subWeeks($i)->startOfWeek();
                $endOfWeek = Carbon::now()->subWeeks($i)->endOfWeek();
                
                $labels[] = 'Minggu ' . (4 - $i);
                
                $count = Consultation::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();
                $data[] = $count;
            }
        } else {
            // Get last 7 days for more "realtime" feel
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $labels[] = $date->format('D');
                
                $count = Consultation::whereDate('created_at', $date->toDateString())->count();
                $data[] = $count;
            }
        }
        
        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    private function getCommonSymptoms()
    {
        // This is a bit complex due to JSON structure, but let's approximate
        $consultations = Consultation::all();
        $symptomCounts = [];
        
        foreach ($consultations as $consultation) {
            $symptoms = $consultation->user_data['symptoms'] ?? [];
            foreach ($symptoms as $symptom => $severity) {
                if ($severity !== 'none') {
                    $symptomCounts[$symptom] = ($symptomCounts[$symptom] ?? 0) + 1;
                }
            }
        }

        $labels = [
            'demam_tinggi' => 'Demam Tinggi',
            'sakit_kepala' => 'Sakit Kepala',
            'nyeri_otot' => 'Nyeri Otot',
            'mual_muntah' => 'Mual/Muntah',
            'ruam_kulit' => 'Ruam Kulit',
        ];

        $formatted = [];
        foreach ($symptomCounts as $key => $count) {
            if (isset($labels[$key])) {
                $formatted[] = [
                    'symptom' => $labels[$key],
                    'count' => $count,
                ];
            }
        }
        
        return collect($formatted)->sortByDesc('count')->values();
    }

    private function getMapData()
    {
        $consultations = Consultation::all();
        
        $locationCounts = [];
        foreach ($consultations as $c) {
            $location = $c->user_data['personal_data']['location'] ?? null;
            if ($location && trim($location) !== '' && strtolower(trim($location)) !== 'null') {
                $location = ucwords(strtolower(trim($location)));
                $locationCounts[$location] = ($locationCounts[$location] ?? 0) + 1;
            }
        }

        $coordinates = [
            'Medan' => ['lat' => 3.5952, 'lng' => 98.6722],
            'Jakarta' => ['lat' => -6.2088, 'lng' => 106.8456],
            'Surabaya' => ['lat' => -7.2575, 'lng' => 112.7521],
            'Bandung' => ['lat' => -6.9175, 'lng' => 107.6191],
            'Makassar' => ['lat' => -5.1477, 'lng' => 119.4327],
            'Semarang' => ['lat' => -6.9667, 'lng' => 110.4167],
            'Yogyakarta' => ['lat' => -7.7956, 'lng' => 110.3695],
            'Palembang' => ['lat' => -2.9909, 'lng' => 104.7566],
            'Denpasar' => ['lat' => -8.6705, 'lng' => 115.2126],
            'Jakarta Pusat' => ['lat' => -6.1751, 'lng' => 106.8650],
            'Jakarta Utara' => ['lat' => -6.1384, 'lng' => 106.8759],
            'Jakarta Barat' => ['lat' => -6.1352, 'lng' => 106.8133],
            'Jakarta Selatan' => ['lat' => -6.2615, 'lng' => 106.8106],
            'Jakarta Timur' => ['lat' => -6.2250, 'lng' => 106.9004],
        ];

        if (empty($locationCounts)) {
            return [
                ['area' => 'Jakarta Pusat', 'cases' => 15, 'lat' => -6.1751, 'lng' => 106.8650],
                ['area' => 'Jakarta Utara', 'cases' => 12, 'lat' => -6.1384, 'lng' => 106.8759],
                ['area' => 'Jakarta Barat', 'cases' => 18, 'lat' => -6.1352, 'lng' => 106.8133],
                ['area' => 'Jakarta Selatan', 'cases' => 21, 'lat' => -6.2615, 'lng' => 106.8106],
                ['area' => 'Jakarta Timur', 'cases' => 9, 'lat' => -6.2250, 'lng' => 106.9004],
            ];
        }

        $formatted = [];
        foreach ($locationCounts as $area => $count) {
            $coords = $coordinates[$area] ?? ['lat' => -6.2088 + (rand(-100, 100) / 1000), 'lng' => 106.8456 + (rand(-100, 100) / 1000)];
            $formatted[] = [
                'area' => $area,
                'cases' => $count,
                'lat' => $coords['lat'],
                'lng' => $coords['lng']
            ];
        }

        // Sort by cases count descending
        return collect($formatted)->sortByDesc('cases')->values()->all();
    }

    private function getMainSymptoms($consultation)
    {
        $symptoms = $consultation->user_data['symptoms'] ?? [];
        $activeSymptoms = array_filter($symptoms, fn($s) => $s !== 'none');
        $mainSymptoms = array_keys(array_slice($activeSymptoms, 0, 2));
        
        $labels = [
            'demam_tinggi' => 'Demam Tinggi',
            'sakit_kepala' => 'Sakit Kepala',
            'nyeri_otot' => 'Nyeri Otot',
            'mual_muntah' => 'Mual/Muntah',
            'ruam_kulit' => 'Ruam Kulit',
        ];
        
        return collect($mainSymptoms)->map(fn($symptom) => $labels[$symptom] ?? $symptom)->implode(', ');
    }

    private function getRecommendedAction($riskLevel)
    {
        return match($riskLevel) {
            'tinggi' => 'Segera Rujuk',
            'sedang' => 'Beri Cairan',
            'rendah' => 'Edukasi',
            default => 'Edukasi'
        };
    }

    public function consultations()
    {
        $consultations = Consultation::with('user')->latest()
            ->paginate(20);
            
        return view('admin.consultations', compact('consultations'));
    }

    public function users()
    {
        $users = User::where('role', 'user')
            ->latest()
            ->paginate(20);
            
        return view('admin.users', compact('users'));
    }

    public function reports()
    {
        $monthlyStats = $this->getMonthlyStats();
        $riskLevelStats = $this->getRiskLevelStats();
        
        return view('admin.reports', compact('monthlyStats', 'riskLevelStats'));
    }

    private function getMonthlyStats()
    {
        // Simple approximation for JSON extraction in different DBs
        return Consultation::latest()->take(100)->get()->groupBy(function($c) {
            return $c->created_at->format('Y-m');
        })->map(function($group) {
            return (object)[
                'year' => $group->first()->created_at->year,
                'month' => $group->first()->created_at->month,
                'total' => $group->count(),
                'high_risk' => $group->filter(fn($c) => ($c->result['risk_level'] ?? '') === 'tinggi')->count()
            ];
        });
    }

    private function getRiskLevelStats()
    {
        return [
            'tinggi' => Consultation::whereJsonContains('result->risk_level', 'tinggi')->count(),
            'sedang' => Consultation::whereJsonContains('result->risk_level', 'sedang')->count(),
            'rendah' => Consultation::whereJsonContains('result->risk_level', 'rendah')->count(),
        ];
    }
}