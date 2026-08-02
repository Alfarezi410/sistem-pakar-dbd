@extends('layouts.app')

@section('title', 'FAQ - Pertanyaan Seputar DBD')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h1>
            <p class="text-xl text-gray-600">Pertanyaan yang sering diajukan seputar DBD dan sistem deteksi dini</p>
        </div>

        <!-- Back to Education -->
        <div class="mb-8">
            <a href="{{ route('education.index') }}" 
               class="inline-flex items-center text-blue-600 hover:text-blue-800">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Edukasi
            </a>
        </div>

        <!-- FAQ Accordion -->
        <div class="bg-white rounded-lg shadow-lg">
            @foreach($faqs as $index => $faq)
            <div class="border-b border-gray-200 last:border-b-0">
                <button class="faq-button w-full px-6 py-4 text-left focus:outline-none focus:bg-gray-50 hover:bg-gray-50 transition-colors"
                        data-target="faq-{{ $index }}">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900 pr-4">{{ $faq['question'] }}</h3>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform duration-200" 
                           id="icon-{{ $index }}"></i>
                    </div>
                </button>
                <div class="faq-content hidden px-6 pb-4" id="faq-{{ $index }}">
                    <p class="text-gray-700 leading-relaxed">{{ $faq['answer'] }}</p>
                </div>
            </div>
            @endforeach

            <!-- Additional FAQs -->
            <div class="border-b border-gray-200">
                <button class="faq-button w-full px-6 py-4 text-left focus:outline-none focus:bg-gray-50 hover:bg-gray-50 transition-colors"
                        data-target="faq-additional-1">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900 pr-4">Bagaimana cara kerja sistem pakar ini?</h3>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform duration-200" 
                           id="icon-additional-1"></i>
                    </div>
                </button>
                <div class="faq-content hidden px-6 pb-4" id="faq-additional-1">
                    <p class="text-gray-700 leading-relaxed">
                        Sistem ini menggunakan metode Forward Chaining dan Certainty Factor (CF). Forward Chaining adalah metode inferensi yang dimulai dari fakta-fakta yang diketahui (gejala yang dialami) untuk mencapai kesimpulan (diagnosis). Certainty Factor digunakan untuk mengukur tingkat keyakinan terhadap suatu fakta atau aturan, dengan nilai antara 0-1 yang kemudian dikonversi menjadi persentase.
                    </p>
                </div>
            </div>

            <div class="border-b border-gray-200">
                <button class="faq-button w-full px-6 py-4 text-left focus:outline-none focus:bg-gray-50 hover:bg-gray-50 transition-colors"
                        data-target="faq-additional-2">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900 pr-4">Seberapa akurat sistem ini?</h3>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform duration-200" 
                           id="icon-additional-2"></i>
                    </div>
                </button>
                <div class="faq-content hidden px-6 pb-4" id="faq-additional-2">
                    <p class="text-gray-700 leading-relaxed">
                        Sistem ini dirancang sebagai alat bantu deteksi dini dengan tingkat akurasi yang baik berdasarkan knowledge base medis. Namun, akurasi dapat bervariasi tergantung pada kelengkapan dan keakuratan input gejala. Sistem ini tidak menggantikan diagnosis medis profesional dan hasil harus selalu dikonfirmasi oleh tenaga medis yang kompeten.
                    </p>
                </div>
            </div>

            <div class="border-b border-gray-200">
                <button class="faq-button w-full px-6 py-4 text-left focus:outline-none focus:bg-gray-50 hover:bg-gray-50 transition-colors"
                        data-target="faq-additional-3">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900 pr-4">Apakah data saya aman?</h3>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform duration-200" 
                           id="icon-additional-3"></i>
                    </div>
                </button>
                <div class="faq-content hidden px-6 pb-4" id="faq-additional-3">
                    <p class="text-gray-700 leading-relaxed">
                        Ya, data Anda aman. Kami tidak menyimpan informasi pribadi yang dapat mengidentifikasi Anda secara langsung. Data konsultasi disimpan secara anonim untuk keperluan analisis dan peningkatan sistem. Kami berkomitmen untuk menjaga privasi dan keamanan data pengguna sesuai dengan standar keamanan yang berlaku.
                    </p>
                </div>
            </div>

            <div class="border-b border-gray-200">
                <button class="faq-button w-full px-6 py-4 text-left focus:outline-none focus:bg-gray-50 hover:bg-gray-50 transition-colors"
                        data-target="faq-additional-4">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900 pr-4">Bisakah sistem ini mendeteksi penyakit lain selain DBD?</h3>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform duration-200" 
                           id="icon-additional-4"></i>
                    </div>
                </button>
                <div class="faq-content hidden px-6 pb-4" id="faq-additional-4">
                    <p class="text-gray-700 leading-relaxed">
                        Sistem ini dirancang khusus untuk deteksi dini DBD berdasarkan knowledge base dan aturan-aturan yang spesifik untuk penyakit tersebut. Meskipun beberapa gejala mungkin mirip dengan penyakit lain, sistem ini tidak dirancang untuk mendiagnosis penyakit selain DBD. Jika hasil menunjukkan "Bukan DBD", disarankan untuk konsultasi dengan dokter untuk diagnosis yang tepat.
                    </p>
                </div>
            </div>

            <div class="border-b border-gray-200">
                <button class="faq-button w-full px-6 py-4 text-left focus:outline-none focus:bg-gray-50 hover:bg-gray-50 transition-colors"
                        data-target="faq-additional-5">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900 pr-4">Apa yang harus dilakukan jika hasil menunjukkan risiko tinggi?</h3>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform duration-200" 
                           id="icon-additional-5"></i>
                    </div>
                </button>
                <div class="faq-content hidden px-6 pb-4" id="faq-additional-5">
                    <p class="text-gray-700 leading-relaxed">
                        Jika hasil menunjukkan risiko tinggi DBD, segera lakukan hal berikut: 1) Konsultasi ke dokter atau rumah sakit terdekat, 2) Bawa hasil konsultasi sistem sebagai referensi, 3) Lakukan tes darah lengkap untuk konfirmasi, 4) Perbanyak minum air putih, 5) Istirahat total, 6) Hindari obat aspirin atau ibuprofen, 7) Monitor gejala secara berkala.
                    </p>
                </div>
            </div>

            <div class="border-b border-gray-200">
                <button class="faq-button w-full px-6 py-4 text-left focus:outline-none focus:bg-gray-50 hover:bg-gray-50 transition-colors"
                        data-target="faq-additional-6">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900 pr-4">Berapa lama proses konsultasi?</h3>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform duration-200" 
                           id="icon-additional-6"></i>
                    </div>
                </button>
                <div class="faq-content hidden px-6 pb-4" id="faq-additional-6">
                    <p class="text-gray-700 leading-relaxed">
                        Proses konsultasi sangat cepat, hanya membutuhkan waktu 3-5 menit. Terdiri dari 3 langkah: 1) Input data diri (1 menit), 2) Pilih gejala dan tingkat keparahan (2-3 menit), 3) Konfirmasi dan analisis (1 menit). Hasil akan langsung tersedia setelah proses analisis selesai.
                    </p>
                </div>
            </div>

            <div class="border-b border-gray-200 last:border-b-0">
                <button class="faq-button w-full px-6 py-4 text-left focus:outline-none focus:bg-gray-50 hover:bg-gray-50 transition-colors"
                        data-target="faq-additional-7">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900 pr-4">Apakah bisa digunakan untuk anak-anak?</h3>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform duration-200" 
                           id="icon-additional-7"></i>
                    </div>
                </button>
                <div class="faq-content hidden px-6 pb-4" id="faq-additional-7">
                    <p class="text-gray-700 leading-relaxed">
                        Ya, sistem ini dapat digunakan untuk anak-anak dengan bantuan orang tua atau wali. Namun, perlu diingat bahwa gejala DBD pada anak-anak bisa berbeda dan seringkali lebih sulit dideteksi. Untuk anak-anak, sangat disarankan untuk segera konsultasi ke dokter anak jika mengalami demam tinggi, terlepas dari hasil sistem ini. Orang tua harus lebih waspada terhadap tanda-tanda dehidrasi dan perubahan perilaku pada anak.
                    </p>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="mt-12 bg-blue-50 rounded-lg p-8 text-center">
            <h3 class="text-2xl font-bold text-blue-900 mb-4">Masih Ada Pertanyaan?</h3>
            <p class="text-blue-800 mb-6">
                Jika Anda memiliki pertanyaan lain yang tidak terjawab di sini, jangan ragu untuk berkonsultasi langsung dengan tenaga medis profesional.
            </p>
            <div class="space-y-4 md:space-y-0 md:space-x-4 md:flex md:justify-center">
                <a href="{{ route('consultation.index') }}" 
                   class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                    <i class="fas fa-stethoscope mr-2"></i>
                    Mulai Konsultasi
                </a>
                <a href="{{ route('education.index') }}" 
                   class="inline-block border-2 border-blue-600 text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-600 hover:text-white transition-colors">
                    <i class="fas fa-book mr-2"></i>
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const faqButtons = document.querySelectorAll('.faq-button');
    
    faqButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const content = document.getElementById(targetId);
            const icon = document.getElementById('icon-' + targetId.replace('faq-', ''));
            
            // Close all other FAQ items
            faqButtons.forEach(otherButton => {
                if (otherButton !== this) {
                    const otherTargetId = otherButton.getAttribute('data-target');
                    const otherContent = document.getElementById(otherTargetId);
                    const otherIcon = document.getElementById('icon-' + otherTargetId.replace('faq-', ''));
                    
                    if (otherContent && !otherContent.classList.contains('hidden')) {
                        otherContent.classList.add('hidden');
                        if (otherIcon) {
                            otherIcon.classList.remove('rotate-180');
                        }
                    }
                }
            });
            
            // Toggle current FAQ item
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                if (icon) {
                    icon.classList.add('rotate-180');
                }
            } else {
                content.classList.add('hidden');
                if (icon) {
                    icon.classList.remove('rotate-180');
                }
            }
        });
    });
});
</script>
@endpush
@endsection