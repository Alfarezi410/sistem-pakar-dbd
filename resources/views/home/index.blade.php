@extends('layouts.app')

@section('title', 'Deteksi Dini DBD - Sistem Pakar')

@section('content')
<!-- Hero Section -->
<section class="gradient-bg text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Deteksi Dini DBD
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-red-100">
                    Sistem pakar untuk deteksi dini Demam Berdarah Dengue menggunakan teknologi Forward Chaining dan Certainty Factor
                </p>
                <div class="space-y-4 md:space-y-0 md:space-x-4 md:flex">
                    <a href="{{ route('consultation.index') }}" class="inline-block bg-white text-red-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-red-50 transition-colors shadow-lg">
                        <i class="fas fa-stethoscope mr-2"></i>
                        Mulai Konsultasi
                    </a>
                    <a href="{{ route('education.index') }}" class="inline-block border-2 border-white text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-white hover:text-red-600 transition-colors">
                        <i class="fas fa-book mr-2"></i>
                        Pelajari DBD
                    </a>
                </div>
            </div>
            <div class="text-center">
                <div class="bg-white bg-opacity-10 rounded-2xl p-6 backdrop-blur-sm border border-white border-opacity-10 shadow-2xl transition-all duration-300 hover:scale-105">
                    <img src="{{ asset('images/gambardokter.png') }}" alt="dr. Ahmad Alfarezi" class="w-64 h-64 object-cover mx-auto rounded-xl mb-6 shadow-lg border-2 border-emerald-400">
                    <h3 class="text-2xl font-bold mb-3 text-white">Konsultasi Cepat & Akurat</h3>
                    <p class="text-emerald-50 text-sm leading-relaxed">
                        Dapatkan analisis gejala DBD dalam 3 langkah mudah yang divalidasi dengan tingkat keyakinan tinggi oleh keahlian dr. Ahmad Alfarezi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cara Kerja Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Cara Kerja Sistem
            </h2>
            <p class="text-xl text-gray-600">
                Proses deteksi dini DBD dalam 3 langkah sederhana
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-user text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-4">1. Input Data Diri</h3>
                <p class="text-gray-600">
                    Masukkan data pribadi seperti umur, jenis kelamin, dan lama demam yang dialami
                </p>
            </div>
            
            <div class="text-center">
                <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-clipboard-list text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-4">2. Pilih Gejala</h3>
                <p class="text-gray-600">
                    Pilih gejala yang dialami beserta tingkat keparahannya (ringan, sedang, berat)
                </p>
            </div>
            
            <div class="text-center">
                <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-chart-line text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-4">3. Hasil Analisis</h3>
                <p class="text-gray-600">
                    Dapatkan hasil diagnosis dengan tingkat keyakinan dan rekomendasi tindakan
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Statistik Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Statistik Sistem
            </h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg p-8 text-center card-shadow">
                <div class="text-4xl font-bold text-red-600 mb-2">{{ number_format($stats['total_consultations']) }}</div>
                <div class="text-gray-600">Total Konsultasi</div>
            </div>
            
            <div class="bg-white rounded-lg p-8 text-center card-shadow">
                <div class="text-4xl font-bold text-green-600 mb-2">{{ number_format($stats['today_consultations']) }}</div>
                <div class="text-gray-600">Konsultasi Hari Ini</div>
            </div>
            
            <div class="bg-white rounded-lg p-8 text-center card-shadow">
                <div class="text-4xl font-bold text-blue-600 mb-2">{{ $stats['last_update'] }}</div>
                <div class="text-gray-600">Update Terakhir</div>
            </div>
        </div>
    </div>
</section>

<!-- Disclaimer Section -->
<section class="py-16 bg-yellow-50 border-l-4 border-yellow-400">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-yellow-400 text-2xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-yellow-800 mb-2">
                    Penting untuk Diperhatikan
                </h3>
                <div class="text-yellow-700 space-y-2">
                    <p>• Sistem ini hanya alat bantu deteksi dini, bukan pengganti konsultasi medis profesional</p>
                    <p>• Hasil diagnosis harus dikonfirmasi oleh tenaga medis yang kompeten</p>
                    <p>• Segera konsultasi ke dokter jika mengalami gejala yang mengkhawatirkan</p>
                    <p>• Sistem ini menggunakan metode Forward Chaining dan Certainty Factor untuk analisis</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 gradient-bg text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">
            Mulai Deteksi Dini Sekarang
        </h2>
        <p class="text-xl mb-8 text-red-100">
            Jangan tunggu gejala memburuk. Lakukan deteksi dini untuk penanganan yang lebih baik.
        </p>
        <a href="{{ route('consultation.index') }}" class="inline-block bg-white text-red-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-red-50 transition-colors shadow-lg">
            <i class="fas fa-play mr-2"></i>
            Mulai Konsultasi Gratis
        </a>
    </div>
</section>
@endsection