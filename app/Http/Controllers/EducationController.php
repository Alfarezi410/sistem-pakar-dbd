<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        return view('education.index');
    }

    public function prevention()
    {
        return view('education.prevention');
    }

    public function symptoms()
    {
        return view('education.symptoms');
    }

    public function faq()
    {
        $faqs = [
            [
                'question' => 'Apa itu DBD?',
                'answer' => 'Demam Berdarah Dengue (DBD) adalah penyakit yang disebabkan oleh virus dengue yang ditularkan melalui gigitan nyamuk Aedes aegypti.'
            ],
            [
                'question' => 'Bagaimana cara mencegah DBD?',
                'answer' => 'Pencegahan utama adalah dengan menerapkan 3M Plus: Menguras, Menutup, Mengubur, plus menghindari gigitan nyamuk.'
            ],
            [
                'question' => 'Kapan harus ke dokter?',
                'answer' => 'Segera ke dokter jika mengalami demam tinggi disertai gejala seperti mual, muntah, sakit kepala hebat, atau bintik merah di kulit.'
            ],
            [
                'question' => 'Apakah sistem ini menggantikan dokter?',
                'answer' => 'Tidak. Sistem ini hanya alat bantu deteksi dini. Diagnosis dan pengobatan tetap harus dilakukan oleh tenaga medis profesional.'
            ]
        ];

        return view('education.faq', compact('faqs'));
    }
}