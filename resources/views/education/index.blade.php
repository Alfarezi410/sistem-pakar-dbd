@extends('layouts.app')

@section('title', 'Edukasi DBD')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Edukasi Demam Berdarah Dengue</h1>
            <p class="text-xl text-gray-600">Pelajari tentang DBD, gejala, pencegahan, dan penanganannya</p>
        </div>

        <!-- Navigation Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <a href="#definisi" class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow text-center">
                <i class="fas fa-book-medical text-4xl text-red-500 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-900">Definisi DBD</h3>
                <p class="text-gray-600 text-sm mt-2">Apa itu Demam Berdarah Dengue</p>
            </a>
            <a href="#gejala" class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow text-center">
                <i class="fas fa-thermometer-half text-4xl text-orange-500 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-900">Gejala DBD</h3>
                <p class="text-gray-600 text-sm mt-2">Kenali tanda-tanda DBD</p>
            </a>
            <a href="#pencegahan" class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow text-center">
                <i class="fas fa-shield-alt text-4xl text-green-500 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-900">Pencegahan</h3>
                <p class="text-gray-600 text-sm mt-2">3M Plus dan tips pencegahan</p>
            </a>
            <a href="{{ route('education.faq') }}" class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow text-center">
                <i class="fas fa-question-circle text-4xl text-blue-500 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-900">FAQ</h3>
                <p class="text-gray-600 text-sm mt-2">Pertanyaan yang sering diajukan</p>
            </a>
        </div>

        <!-- Definisi DBD -->
        <section id="definisi" class="mb-12">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">
                    <i class="fas fa-book-medical text-red-500 mr-3"></i>
                    Apa itu Demam Berdarah Dengue (DBD)?
                </h2>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        <p class="text-gray-700 text-lg leading-relaxed mb-6">
                            Demam Berdarah Dengue (DBD) adalah penyakit infeksi yang disebabkan oleh virus dengue yang ditularkan melalui gigitan nyamuk Aedes aegypti dan Aedes albopictus.
                        </p>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <i class="fas fa-virus text-red-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Penyebab</h4>
                                    <p class="text-gray-700">Virus dengue dengan 4 serotipe (DEN-1, DEN-2, DEN-3, DEN-4)</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-bug text-red-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Vektor</h4>
                                    <p class="text-gray-700">Nyamuk Aedes aegypti (utama) dan Aedes albopictus</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-clock text-red-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Masa Inkubasi</h4>
                                    <p class="text-gray-700">4-7 hari setelah digigit nyamuk yang terinfeksi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-red-50 rounded-lg p-6">
                        <h4 class="font-semibold text-red-900 mb-4">Fakta Penting:</h4>
                        <ul class="space-y-2 text-red-800">
                            <li class="flex items-start">
                                <i class="fas fa-exclamation-circle mr-2 mt-1"></i>
                                <span>DBD dapat menyerang siapa saja, terutama di daerah tropis</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-exclamation-circle mr-2 mt-1"></i>
                                <span>Infeksi kedua dengan serotipe berbeda lebih berbahaya</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-exclamation-circle mr-2 mt-1"></i>
                                <span>Tidak ada obat spesifik, pengobatan bersifat suportif</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-exclamation-circle mr-2 mt-1"></i>
                                <span>Pencegahan adalah kunci utama</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Gejala DBD -->
        <section id="gejala" class="mb-12">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">
                    <i class="fas fa-thermometer-half text-orange-500 mr-3"></i>
                    Gejala Demam Berdarah Dengue
                </h2>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                    <!-- Gejala Umum -->
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Gejala Umum (Fase Demam)</h3>
                        <div class="space-y-3">
                            <div class="flex items-center p-3 bg-orange-50 rounded-lg">
                                <i class="fas fa-thermometer-full text-orange-500 mr-3"></i>
                                <span class="text-gray-700">Demam tinggi mendadak (38-40°C)</span>
                            </div>
                            <div class="flex items-center p-3 bg-orange-50 rounded-lg">
                                <i class="fas fa-head-side-virus text-orange-500 mr-3"></i>
                                <span class="text-gray-700">Sakit kepala hebat</span>
                            </div>
                            <div class="flex items-center p-3 bg-orange-50 rounded-lg">
                                <i class="fas fa-dumbbell text-orange-500 mr-3"></i>
                                <span class="text-gray-700">Nyeri otot dan sendi</span>
                            </div>
                            <div class="flex items-center p-3 bg-orange-50 rounded-lg">
                                <i class="fas fa-dizzy text-orange-500 mr-3"></i>
                                <span class="text-gray-700">Mual dan muntah</span>
                            </div>
                            <div class="flex items-center p-3 bg-orange-50 rounded-lg">
                                <i class="fas fa-tired text-orange-500 mr-3"></i>
                                <span class="text-gray-700">Lemas dan kehilangan nafsu makan</span>
                            </div>
                        </div>
                    </div>

                    <!-- Gejala Bahaya -->
                    <div>
                        <h3 class="text-xl font-semibold text-red-900 mb-4">Tanda Bahaya (Segera ke Dokter!)</h3>
                        <div class="space-y-3">
                            <div class="flex items-center p-3 bg-red-50 rounded-lg border border-red-200">
                                <i class="fas fa-allergies text-red-500 mr-3"></i>
                                <span class="text-red-800">Ruam kulit atau bintik merah</span>
                            </div>
                            <div class="flex items-center p-3 bg-red-50 rounded-lg border border-red-200">
                                <i class="fas fa-tint text-red-500 mr-3"></i>
                                <span class="text-red-800">Mimisan atau gusi berdarah</span>
                            </div>
                            <div class="flex items-center p-3 bg-red-50 rounded-lg border border-red-200">
                                <i class="fas fa-lungs-virus text-red-500 mr-3"></i>
                                <span class="text-red-800">Sesak napas</span>
                            </div>
                            <div class="flex items-center p-3 bg-red-50 rounded-lg border border-red-200">
                                <i class="fas fa-hand-holding-medical text-red-500 mr-3"></i>
                                <span class="text-red-800">Nyeri perut hebat</span>
                            </div>
                            <div class="flex items-center p-3 bg-red-50 rounded-lg border border-red-200">
                                <i class="fas fa-dizzy text-red-500 mr-3"></i>
                                <span class="text-red-800">Muntah terus-menerus</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fase DBD -->
                <div class="bg-blue-50 rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-blue-900 mb-4">3 Fase DBD</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                                <span class="text-blue-600 font-bold text-xl">1</span>
                            </div>
                            <h4 class="font-semibold text-blue-900 mb-2">Fase Demam</h4>
                            <p class="text-blue-800 text-sm">Hari 1-3: Demam tinggi, sakit kepala, nyeri otot</p>
                        </div>
                        <div class="text-center">
                            <div class="bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                                <span class="text-yellow-600 font-bold text-xl">2</span>
                            </div>
                            <h4 class="font-semibold text-yellow-900 mb-2">Fase Kritis</h4>
                            <p class="text-yellow-800 text-sm">Hari 4-6: Demam turun, tapi kondisi bisa memburuk</p>
                        </div>
                        <div class="text-center">
                            <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                                <span class="text-green-600 font-bold text-xl">3</span>
                            </div>
                            <h4 class="font-semibold text-green-900 mb-2">Fase Pemulihan</h4>
                            <p class="text-green-800 text-sm">Hari 7-10: Kondisi membaik, nafsu makan kembali</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pencegahan -->
        <section id="pencegahan" class="mb-12">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">
                    <i class="fas fa-shield-alt text-green-500 mr-3"></i>
                    Pencegahan DBD dengan 3M Plus
                </h2>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-xl font-semibold text-green-900 mb-4">3M (Tiga M)</h3>
                        <div class="space-y-4">
                            <div class="flex items-start p-4 bg-green-50 rounded-lg">
                                <div class="bg-green-100 w-12 h-12 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-tint text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-green-900">Menguras</h4>
                                    <p class="text-green-800 text-sm">Menguras tempat penampungan air seperti bak mandi, ember, drum air</p>
                                </div>
                            </div>
                            <div class="flex items-start p-4 bg-green-50 rounded-lg">
                                <div class="bg-green-100 w-12 h-12 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-lock text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-green-900">Menutup</h4>
                                    <p class="text-green-800 text-sm">Menutup rapat tempat penyimpanan air</p>
                                </div>
                            </div>
                            <div class="flex items-start p-4 bg-green-50 rounded-lg">
                                <div class="bg-green-100 w-12 h-12 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-seedling text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-green-900">Mengubur</h4>
                                    <p class="text-green-800 text-sm">Mengubur atau menyingkirkan barang bekas yang dapat menampung air</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-xl font-semibold text-blue-900 mb-4">Plus (Tambahan)</h3>
                        <div class="space-y-3">
                            <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                                <i class="fas fa-fish text-blue-500 mr-3"></i>
                                <span class="text-blue-800">Memelihara ikan pemakan jentik</span>
                            </div>
                            <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                                <i class="fas fa-spray-can text-blue-500 mr-3"></i>
                                <span class="text-blue-800">Menggunakan obat anti nyamuk</span>
                            </div>
                            <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                                <i class="fas fa-bed text-blue-500 mr-3"></i>
                                <span class="text-blue-800">Menggunakan kelambu saat tidur</span>
                            </div>
                            <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                                <i class="fas fa-tshirt text-blue-500 mr-3"></i>
                                <span class="text-blue-800">Memakai pakaian panjang</span>
                            </div>
                            <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                                <i class="fas fa-leaf text-blue-500 mr-3"></i>
                                <span class="text-blue-800">Menanam tanaman pengusir nyamuk</span>
                            </div>
                            <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                                <i class="fas fa-home text-blue-500 mr-3"></i>
                                <span class="text-blue-800">Menjaga kebersihan lingkungan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kapan Harus ke Dokter -->
        <section class="mb-12">
            <div class="bg-red-50 border border-red-200 rounded-lg p-8">
                <h2 class="text-3xl font-bold text-red-900 mb-6">
                    <i class="fas fa-hospital text-red-500 mr-3"></i>
                    Kapan Harus Segera ke Dokter?
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-semibold text-red-900 mb-3">Gejala Darurat:</h3>
                        <ul class="space-y-2">
                            <li class="flex items-center text-red-800">
                                <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                                <span>Demam tinggi lebih dari 3 hari</span>
                            </li>
                            <li class="flex items-center text-red-800">
                                <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                                <span>Muntah terus-menerus</span>
                            </li>
                            <li class="flex items-center text-red-800">
                                <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                                <span>Nyeri perut hebat</span>
                            </li>
                            <li class="flex items-center text-red-800">
                                <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                                <span>Sesak napas</span>
                            </li>
                            <li class="flex items-center text-red-800">
                                <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                                <span>Bintik merah di kulit</span>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-red-900 mb-3">Yang Harus Dilakukan:</h3>
                        <ul class="space-y-2">
                            <li class="flex items-center text-red-800">
                                <i class="fas fa-check-circle text-red-500 mr-2"></i>
                                <span>Segera ke rumah sakit terdekat</span>
                            </li>
                            <li class="flex items-center text-red-800">
                                <i class="fas fa-check-circle text-red-500 mr-2"></i>
                                <span>Bawa hasil tes darah jika ada</span>
                            </li>
                            <li class="flex items-center text-red-800">
                                <i class="fas fa-check-circle text-red-500 mr-2"></i>
                                <span>Catat gejala yang dialami</span>
                            </li>
                            <li class="flex items-center text-red-800">
                                <i class="fas fa-check-circle text-red-500 mr-2"></i>
                                <span>Jangan panik, tetap tenang</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <div class="text-center">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Merasa Mengalami Gejala DBD?</h3>
                <p class="text-gray-600 mb-6">Gunakan sistem deteksi dini kami untuk analisis awal gejala Anda</p>
                <a href="{{ route('consultation.index') }}" 
                   class="inline-block bg-red-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors">
                    <i class="fas fa-stethoscope mr-2"></i>
                    Mulai Konsultasi
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
</script>
@endpush
@endsection