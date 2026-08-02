<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistics for dashboard
        $stats = [
            'total_consultations' => Consultation::count(),
            'today_consultations' => Consultation::whereDate('created_at', today())->count(),
            'total_users' => User::where('is_admin', false)->count(),
            'total_rules' => 45, // Static for now
            'total_symptoms' => 37, // Static for now
            'total_diseases' => 5, // Static for now
        ];

        // Recent consultations
        $recentConsultations = Consultation::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Consultation trend (last 7 days)
        $consultationTrend = Consultation::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Diagnosis distribution
        $diagnosisDistribution = Consultation::select(
                DB::raw('JSON_UNQUOTE(JSON_EXTRACT(result, "$.risk_level")) as risk_level'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy(DB::raw('JSON_UNQUOTE(JSON_EXTRACT(result, "$.risk_level"))'))
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentConsultations',
            'consultationTrend',
            'diagnosisDistribution'
        ));
    }

    public function consultations()
    {
        return view('admin.consultations');
    }

    public function symptoms()
    {
        return view('admin.symptoms');
    }

    public function diseases()
    {
        return view('admin.diseases');
    }

    public function rules()
    {
        return view('admin.rules');
    }

    public function certaintyFactors()
    {
        return view('admin.certainty-factors');
    }

    public function knowledgeBase()
    {
        return view('admin.knowledge-base');
    }

    public function recommendations()
    {
        return view('admin.recommendations');
    }

    public function users()
    {
        return view('admin.users');
    }

    public function consultationHistory()
    {
        return view('admin.consultation-history');
    }

    public function reports()
    {
        return view('admin.reports');
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function backup()
    {
        return view('admin.backup');
    }
}
