@extends('layouts.app')

@section('title', 'Konsultasi - Konfirmasi')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Progress Steps -->
        <div class="mb-8">
            <div class="flex items-center justify-center">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <div class="step-completed w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="ml-2 text-sm font-medium text-green-600">Data Diri</span>
                    </div>
                    <div class="w-16 h-1 bg-green-500"></div>
                    <div class="flex items-center">
                        <div class="step-completed w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="ml-2 text-sm font-medium text-green-600">Gejala</span>
                    </div>
                    <div class="w-16 h-1 bg-green-500"></div>
                    <div class="flex items-center">
                        <div class="step-active w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold">
                            3
                        </div>
                        <span class="ml-2 text-sm font-medium text-red-600">Konfirmasi</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Konfirmasi Data</h1>
                <p class="text-gray-600">Periksa kembali data yang telah Anda masukkan sebelum melakukan analisis</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Data Diri -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-user text-blue-500 mr-2"></i>
                        Data Diri
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Umur:</span>
                            <span class="font-medium">{{ $data['personal_data']['age'] ?? '-' }} tahun</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Jenis Kelamin:</span>
                            <span class="font-medium">
                                {{ ($data['personal_data']['gender'] ?? '') == 'male' ? 'Laki-laki' : 'Perempuan' }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Lokasi:</span>
                            <span class="font-medium">{{ $data['personal_data']['location'] ?? 'Tidak disebutkan' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Lama Demam:</span>
                            <span class="font-medium">Hari ke-{{ $data['personal_data']['fever_days'] ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('consultation.step', ['step' => 1]) }}" 
                           class="text-blue-600 hover:text-blue-800 text-sm">
                            <i class="fas fa-edit mr-1"></i>
                            Edit Data Diri
                        </a>
                    </div>
                </div>

                <!-- Gejala -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-clipboard-list text-red-500 mr-2"></i>
                        Gejala yang Dialami
                    </h3>
                    @if(!empty($data['symptoms']))
                        <div class="space-y-2">
                            @foreach($data['symptoms'] as $symptomCode => $severity)
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700">{{ $symptomLabels[$symptomCode] ?? $symptomCode }}</span>
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        {{ $severity == 'ringan' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $severity == 'sedang' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $severity == 'berat' ? 'bg-red-100 text-red-800' : '' }}">
                                        {{ ucfirst($severity) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">Tidak ada gejala yang dipilih</p>
                    @endif
                    <div class="mt-4">
                        <a href="{{ route('consultation.step', ['step' => 2]) }}" 
                           class="text-blue-600 hover:text-blue-800 text-sm">
                            <i class="fas fa-edit mr-1"></i>
                            Edit Gejala
                        </a>
                    </div>
                </div>
            </div>

            <!-- Warning if dangerous symptoms -->
            @if(!empty($data['symptoms']) && (isset($data['symptoms']['sesak_napas']) || isset($data['symptoms']['ruam_kulit']) || isset($data['symptoms']['bintik_merah'])))
            <div class="mt-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3 mt-1"></i>
                    <div>
                        <h4 class="text-red-900 font-semibold mb-2">Tanda Bahaya Terdeteksi</h4>
                        <p class="text-red-800 text-sm">
                            Beberapa gejala yang Anda pilih menunjukkan tanda bahaya. Sangat disarankan untuk segera konsultasi ke dokter atau rumah sakit terdekat, terlepas dari hasil analisis sistem ini.
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Disclaimer -->
            <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-yellow-500 text-xl mr-3 mt-1"></i>
                    <div>
                        <h4 class="text-yellow-900 font-semibold mb-2">Penting untuk Diingat</h4>
                        <ul class="text-yellow-800 text-sm space-y-1">
                            <li>• Sistem ini hanya alat bantu deteksi dini, bukan pengganti konsultasi medis</li>
                            <li>• Hasil analisis harus dikonfirmasi oleh tenaga medis profesional</li>
                            <li>• Segera ke dokter jika gejala memburuk atau muncul gejala baru</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <form action="{{ route('consultation.analyze') }}" method="POST" class="mt-8">
                @csrf
                <div class="flex justify-between">
                    <a href="{{ route('consultation.step', ['step' => 2]) }}" 
                       class="bg-gray-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-600 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                    <button type="submit" 
                            onclick="showLoading()"
                            class="bg-red-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fas fa-search mr-2"></i>
                        Analisis Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection