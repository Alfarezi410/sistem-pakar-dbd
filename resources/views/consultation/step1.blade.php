@extends('layouts.app')

@section('title', 'Konsultasi - Data Diri')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Progress Steps -->
        <div class="mb-8">
            <div class="flex items-center justify-center">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <div class="step-active w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold">
                            1
                        </div>
                        <span class="ml-2 text-sm font-medium text-red-600">Data Diri</span>
                    </div>
                    <div class="w-16 h-1 bg-gray-300"></div>
                    <div class="flex items-center">
                        <div class="step-inactive w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold">
                            2
                        </div>
                        <span class="ml-2 text-sm font-medium text-gray-500">Gejala</span>
                    </div>
                    <div class="w-16 h-1 bg-gray-300"></div>
                    <div class="flex items-center">
                        <div class="step-inactive w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold">
                            3
                        </div>
                        <span class="ml-2 text-sm font-medium text-gray-500">Hasil</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Section -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-gray-900 mb-2">Data Diri</h1>
                        <p class="text-gray-600">Masukkan data pribadi Anda untuk memulai konsultasi</p>
                    </div>

                    <form action="{{ route('consultation.process', ['step' => 1]) }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <!-- Umur -->
                        <div>
                            <label for="age" class="block text-sm font-medium text-gray-700 mb-2">
                                Umur <span class="text-red-500">*</span>
                            </label>
                            <input type="number" 
                                   id="age" 
                                   name="age" 
                                   min="1" 
                                   max="120" 
                                   value="{{ old('age', $data['personal_data']['age'] ?? '') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('age') border-red-500 @enderror"
                                   placeholder="Masukkan umur Anda"
                                   required>
                            @error('age')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jenis Kelamin -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Jenis Kelamin <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-2 gap-4">
                                <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 @error('gender') border-red-500 @enderror">
                                    <input type="radio" 
                                           name="gender" 
                                           value="male" 
                                           {{ old('gender', $data['personal_data']['gender'] ?? '') == 'male' ? 'checked' : '' }}
                                           class="text-red-600 focus:ring-red-500"
                                           required>
                                    <span class="ml-3 text-gray-700">
                                        <i class="fas fa-mars text-blue-500 mr-2"></i>
                                        Laki-laki
                                    </span>
                                </label>
                                <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 @error('gender') border-red-500 @enderror">
                                    <input type="radio" 
                                           name="gender" 
                                           value="female" 
                                           {{ old('gender', $data['personal_data']['gender'] ?? '') == 'female' ? 'checked' : '' }}
                                           class="text-red-600 focus:ring-red-500"
                                           required>
                                    <span class="ml-3 text-gray-700">
                                        <i class="fas fa-venus text-pink-500 mr-2"></i>
                                        Perempuan
                                    </span>
                                </label>
                            </div>
                            @error('gender')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Lokasi -->
                        <div>
                            <label for="location" class="block text-sm font-medium text-gray-700 mb-2">
                                Lokasi (Opsional)
                            </label>
                            <input type="text" 
                                   id="location" 
                                   name="location" 
                                   value="{{ old('location', $data['personal_data']['location'] ?? '') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                   placeholder="Contoh: Jakarta, Bandung, Surabaya">
                        </div>

                        <!-- Lama Demam -->
                        <div>
                            <label for="fever_days" class="block text-sm font-medium text-gray-700 mb-2">
                                Lama Demam (Hari ke-) <span class="text-red-500">*</span>
                            </label>
                            <select id="fever_days" 
                                    name="fever_days" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('fever_days') border-red-500 @enderror"
                                    required>
                                <option value="">Pilih lama demam</option>
                                @for($i = 1; $i <= 14; $i++)
                                    <option value="{{ $i }}" {{ old('fever_days', $data['personal_data']['fever_days'] ?? '') == $i ? 'selected' : '' }}>
                                        Hari ke-{{ $i }}
                                    </option>
                                @endfor
                                <option value="15" {{ old('fever_days', $data['personal_data']['fever_days'] ?? '') == 15 ? 'selected' : '' }}>
                                    Lebih dari 14 hari
                                </option>
                            </select>
                            @error('fever_days')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end pt-6">
                            <button type="submit" 
                                    class="bg-red-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                Lanjut ke Gejala
                                <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Section -->
            <div class="lg:col-span-1">
                <div class="bg-blue-50 rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-blue-900 mb-3">
                        <i class="fas fa-info-circle mr-2"></i>
                        Informasi
                    </h3>
                    <div class="text-blue-800 text-sm space-y-2">
                        <p>• Data yang Anda masukkan akan digunakan untuk analisis gejala DBD</p>
                        <p>• Semua data bersifat rahasia dan tidak akan disebarluaskan</p>
                        <p>• Proses konsultasi membutuhkan waktu sekitar 3-5 menit</p>
                    </div>
                </div>

                <div class="bg-yellow-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-yellow-900 mb-3">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Peringatan
                    </h3>
                    <div class="text-yellow-800 text-sm space-y-2">
                        <p>• Jika mengalami gejala darurat seperti sesak napas berat, segera ke rumah sakit</p>
                        <p>• Sistem ini hanya alat bantu, bukan pengganti konsultasi dokter</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection