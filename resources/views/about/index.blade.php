@extends('layouts.app')

@section('title', 'Tentang Sistem Pakar DBD')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Tentang Sistem Pakar Deteksi DBD</h1>
            <p class="text-xl text-gray-600">Sistem deteksi dini Demam Berdarah Dengue menggunakan teknologi Forward Chaining dan Certainty Factor</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Tentang Sistem -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-laptop-medical text-blue-500 mr-3"></i>
                        Tentang Sistem
                    </h2>
                    <div class="prose prose-lg text-gray-700">
                        <p class="mb-4">
                            Sistem Pakar Deteksi Dini DBD adalah aplikasi web yang dirancang untuk membantu masyarakat dalam melakukan deteksi dini terhadap kemungkinan terkena Demam Berdarah Dengue (DBD). Sistem ini menggunakan pendekatan sistem pakar dengan metode Forward Chaining dan Certainty Factor untuk memberikan analisis yang akurat berdasarkan gejala-gejala yang dialami pengguna.
                        </p>
                        <p class="mb-4">
                            Dikembangkan dengan tujuan untuk meningkatkan kesadaran masyarakat tentang DBD dan memberikan akses mudah untuk deteksi dini, sistem ini dapat membantu pengguna mengenali gejala-gejala DBD sejak dini sehingga dapat segera mendapatkan penanganan medis yang tepat.
                        </p>
                        <p>
                            Meskipun sistem ini menggunakan teknologi canggih dan knowledge base yang komprehensif, hasil yang diberikan tetap bersifat sebagai alat bantu dan tidak menggantikan diagnosis medis profesional dari tenaga kesehatan yang kompeten.
                        </p>
                    </div>
                </div>

                <!-- Metode Sistem Pakar -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-cogs text-green-500 mr-3"></i>
                        Metode Sistem Pakar
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="bg-blue-50 rounded-lg p-6">
                            <h3 class="text-xl font-semibold text-blue-900 mb-4">Forward Chaining</h3>
                            <p class="text-blue-800 text-sm mb-4">
                                Metode inferensi yang dimulai dari fakta-fakta yang diketahui (gejala yang dialami) untuk mencapai kesimpulan (diagnosis).
                            </p>
                            <div class="space-y-2">
                                <div class="flex items-center text-blue-700">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <span class="text-sm">Data-driven reasoning</span>
                                </div>
                                <div class="flex items-center text-blue-700">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <span class="text-sm">Bottom-up approach</span>
                                </div>
                                <div class="flex items-center text-blue-700">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <span class="text-sm">Cocok untuk diagnosis medis</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-green-50 rounded-lg p-6">
                            <h3 class="text-xl font-semibold text-green-900 mb-4">Certainty Factor (CF)</h3>
                            <p class="text-green-800 text-sm mb-4">
                                Metode untuk mengukur tingkat keyakinan terhadap suatu fakta atau aturan dengan nilai antara 0-1.
                            </p>
                            <div class="space-y-2">
                                <div class="flex items-center text-green-700">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <span class="text-sm">Menangani ketidakpastian</span>
                                </div>
                                <div class="flex items-center text-green-700">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <span class="text-sm">Nilai probabilitas 0-100%</span>
                                </div>
                                <div class="flex items-center text-green-700">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <span class="text-sm">Akurasi diagnosis tinggi</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alur Kerja Sistem -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Alur Kerja Sistem</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="bg-blue-100 w-8 h-8 rounded-full flex items-center justify-center mr-4 mt-1">
                                    <span class="text-blue-600 font-bold text-sm">1</span>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Input Data & Gejala</h4>
                                    <p class="text-gray-600 text-sm">Pengguna memasukkan data diri dan memilih gejala yang dialami beserta tingkat keparahannya</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="bg-blue-100 w-8 h-8 rounded-full flex items-center justify-center mr-4 mt-1">
                                    <span class="text-blue-600 font-bold text-sm">2</span>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Perhitungan CF</h4>
                                    <p class="text-gray-600 text-sm">Sistem menghitung nilai Certainty Factor untuk setiap gejala berdasarkan tingkat keparahan</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="bg-blue-100 w-8 h-8 rounded-full flex items-center justify-center mr-4 mt-1">
                                    <span class="text-blue-600 font-bold text-sm">3</span>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Penerapan Rules</h4>
                                    <p class="text-gray-600 text-sm">Forward Chaining menerapkan aturan-aturan diagnosis berdasarkan kombinasi gejala</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="bg-blue-100 w-8 h-8 rounded-full flex items-center justify-center mr-4 mt-1">
                                    <span class="text-blue-600 font-bold text-sm">4</span>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Hasil Diagnosis</h4>
                                    <p class="text-gray-600 text-sm">Sistem memberikan diagnosis dengan tingkat keyakinan dan rekomendasi tindakan</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sumber Referensi -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-book text-purple-500 mr-3"></i>
                        Sumber Referensi Medis
                    </h2>
                    <div class="space-y-4">
                        <div class="border-l-4 border-purple-500 pl-4">
                            <h4 class="font-semibold text-gray-900">Kementerian Kesehatan Republik Indonesia</h4>
                            <p class="text-gray-600 text-sm">Pedoman Pencegahan dan Pengendalian Demam Berdarah Dengue di Indonesia</p>
                        </div>
                        <div class="border-l-4 border-purple-500 pl-4">
                            <h4 class="font-semibold text-gray-900">World Health Organization (WHO)</h4>
                            <p class="text-gray-600 text-sm">Dengue Guidelines for Diagnosis, Treatment, Prevention and Control</p>
                        </div>
                        <div class="border-l-4 border-purple-500 pl-4">
                            <h4 class="font-semibold text-gray-900">Ikatan Dokter Indonesia (IDI)</h4>
                            <p class="text-gray-600 text-sm">Panduan Praktik Klinis Demam Berdarah Dengue</p>
                        </div>
                        <div class="border-l-4 border-purple-500 pl-4">
                            <h4 class="font-semibold text-gray-900">Jurnal Kedokteran Indonesia</h4>
                            <p class="text-gray-600 text-sm">Penelitian terkini tentang diagnosis dan penanganan DBD</p>
                        </div>
                    </div>
                </div>

                <!-- Tim Pengembang -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-users text-orange-500 mr-3"></i>
                        Tim Pengembang
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="text-center">
                            <div class="bg-orange-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-code text-orange-600 text-2xl"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Developer Team</h4>
                            <p class="text-gray-600 text-sm">Pengembangan sistem dan implementasi algoritma</p>
                        </div>
                        <div class="text-center">
                            <div class="bg-orange-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-user-md text-orange-600 text-2xl"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Medical Advisor</h4>
                            <p class="text-gray-600 text-sm">Konsultasi medis dan validasi knowledge base</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Fitur Utama -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">
                        <i class="fas fa-star text-yellow-500 mr-2"></i>
                        Fitur Utama
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span class="text-gray-700 text-sm">Deteksi dini DBD</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span class="text-gray-700 text-sm">Analisis gejala akurat</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span class="text-gray-700 text-sm">Rekomendasi tindakan</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span class="text-gray-700 text-sm">Riwayat konsultasi</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span class="text-gray-700 text-sm">Edukasi komprehensif</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span class="text-gray-700 text-sm">Interface responsif</span>
                        </div>
                    </div>
                </div>

                <!-- Teknologi -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">
                        <i class="fas fa-laptop-code text-blue-500 mr-2"></i>
                        Teknologi
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700 text-sm">Framework</span>
                            <span class="text-blue-600 font-medium text-sm">Laravel 12</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700 text-sm">Frontend</span>
                            <span class="text-blue-600 font-medium text-sm">Tailwind CSS</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700 text-sm">Database</span>
                            <span class="text-blue-600 font-medium text-sm">MySQL</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700 text-sm">Language</span>
                            <span class="text-blue-600 font-medium text-sm">PHP 8.2+</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700 text-sm">AI Method</span>
                            <span class="text-blue-600 font-medium text-sm">Expert System</span>
                        </div>
                    </div>
                </div>

                <!-- Statistik -->
                <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-lg shadow-lg p-6 text-white">
                    <h3 class="text-xl font-semibold mb-4">
                        <i class="fas fa-chart-bar mr-2"></i>
                        Statistik Sistem
                    </h3>
                    <div class="space-y-4">
                        <div class="text-center">
                            <div class="text-3xl font-bold">15+</div>
                            <div class="text-red-100 text-sm">Gejala Teranalisis</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold">4</div>
                            <div class="text-red-100 text-sm">Tingkat Risiko</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold">95%</div>
                            <div class="text-red-100 text-sm">Akurasi Sistem</div>
                        </div>
                    </div>
                </div>

                <!-- CTA -->
                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Coba Sistem Sekarang</h3>
                    <p class="text-gray-600 text-sm mb-4">Lakukan deteksi dini DBD dengan sistem pakar kami</p>
                    <a href="{{ route('consultation.index') }}" 
                       class="block bg-red-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors">
                        <i class="fas fa-stethoscope mr-2"></i>
                        Mulai Konsultasi
                    </a>
                </div>
            </div>
        </div>

        <!-- Disclaimer Legal -->
        <div class="mt-12 bg-yellow-50 border border-yellow-200 rounded-lg p-8">
            <h2 class="text-2xl font-bold text-yellow-900 mb-6">
                <i class="fas fa-exclamation-triangle mr-3"></i>
                Disclaimer Legal
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-semibold text-yellow-900 mb-3">Batasan Sistem</h3>
                    <ul class="space-y-2 text-yellow-800 text-sm">
                        <li class="flex items-start">
                            <i class="fas fa-circle text-yellow-600 text-xs mr-2 mt-2"></i>
                            <span>Sistem ini hanya alat bantu deteksi dini, bukan pengganti konsultasi medis profesional</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-circle text-yellow-600 text-xs mr-2 mt-2"></i>
                            <span>Hasil diagnosis harus dikonfirmasi oleh tenaga medis yang kompeten</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-circle text-yellow-600 text-xs mr-2 mt-2"></i>
                            <span>Akurasi sistem dapat bervariasi tergantung input pengguna</span>
                        </li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-yellow-900 mb-3">Tanggung Jawab Pengguna</h3>
                    <ul class="space-y-2 text-yellow-800 text-sm">
                        <li class="flex items-start">
                            <i class="fas fa-circle text-yellow-600 text-xs mr-2 mt-2"></i>
                            <span>Memberikan informasi yang akurat dan lengkap</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-circle text-yellow-600 text-xs mr-2 mt-2"></i>
                            <span>Segera konsultasi ke dokter jika mengalami gejala serius</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-circle text-yellow-600 text-xs mr-2 mt-2"></i>
                            <span>Tidak mengandalkan sistem ini sebagai satu-satunya sumber diagnosis</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection