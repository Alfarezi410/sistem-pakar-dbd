<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Statistik untuk landing page
        $stats = [
            'total_consultations' => Consultation::count(),
            'today_consultations' => Consultation::whereDate('created_at', today())->count(),
            'last_update' => now()->format('d M Y'),
        ];

        return view('home.index', compact('stats'));
    }
}