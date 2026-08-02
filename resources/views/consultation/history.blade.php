@extends('layouts.app')

@section('title', 'Riwayat Konsultasi')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Riwayat Konsultasi</h1>
            <p class="text-gray-600">Daftar hasil konsultasi yang pernah dilakukan</p>
        </div>

        <!-- Action Bar -->
        <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
            <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700 font-medium">Total: {{ $consultations->total() }} konsultasi</span>
                </div>
                <a href="{{ route('consultation.index') }}" 
                   class="bg-red-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-red-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Konsultasi Baru
                </a>
            </div>
        </div>

        @if($consultations->count() > 0)
            <!-- Desktop View -->
            <div class="hidden md:block bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal & Waktu
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Hasil Diagnosis
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tingkat Keyakinan
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Data Pasien
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($consultations as $consultation)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $consultation->created_at->format('d M Y') }}</div>
                                    <div class="text-sm text-gray-500">{{ $consultation->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $consultation->diagnosis }}</div>
                                    @php
                                    $badgeClass = match($consultation->risk_level) {
                                        'tinggi' => 'bg-red-100 text-red-800',
                                        'sedang' => 'bg-yellow-100 text-yellow-800',
                                        'rendah' => 'bg-green-100 text-green-800',
                                        default => 'bg-gray-100 text-gray-800'
                                    };
                                    @endphp
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $badgeClass }}">
                                        {{ ucfirst($consultation->risk_level) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="text-sm font-medium text-gray-900">{{ $consultation->confidence }}%</div>
                                        <div class="ml-2 w-16 bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $consultation->confidence }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div>{{ $consultation->user_data['personal_data']['gender'] == 'male' ? 'L' : 'P' }}, {{ $consultation->user_data['personal_data']['age'] }} tahun</div>
                                    <div>Demam hari ke-{{ $consultation->user_data['personal_data']['fever_days'] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('consultation.result', $consultation->id) }}" 
                                       class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="fas fa-eye mr-1"></i>
                                        Detail
                                    </a>
                                    <a href="{{ route('consultation.download', $consultation->id) }}" 
                                       class="text-green-600 hover:text-green-900">
                                        <i class="fas fa-download mr-1"></i>
                                        PDF
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden space-y-4">
                @foreach($consultations as $consultation)
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $consultation->diagnosis }}</h3>
                            <p class="text-sm text-gray-500">{{ $consultation->created_at->format('d M Y, H:i') }} WIB</p>
                        </div>
                        @php
                        $badgeClass = match($consultation->risk_level) {
                            'tinggi' => 'bg-red-100 text-red-800',
                            'sedang' => 'bg-yellow-100 text-yellow-800',
                            'rendah' => 'bg-green-100 text-green-800',
                            default => 'bg-gray-100 text-gray-800'
                        };
                        @endphp
                        <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full {{ $badgeClass }}">
                            {{ ucfirst($consultation->risk_level) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <span class="text-sm text-gray-500">Keyakinan:</span>
                            <div class="flex items-center mt-1">
                                <span class="text-lg font-semibold text-gray-900">{{ $consultation->confidence }}%</span>
                                <div class="ml-2 flex-1 bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $consultation->confidence }}%"></div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Pasien:</span>
                            <p class="text-sm font-medium text-gray-900">
                                {{ $consultation->user_data['personal_data']['gender'] == 'male' ? 'Laki-laki' : 'Perempuan' }}, {{ $consultation->user_data['personal_data']['age'] }} tahun
                            </p>
                            <p class="text-sm text-gray-600">Demam hari ke-{{ $consultation->user_data['personal_data']['fever_days'] }}</p>
                        </div>
                    </div>

                    <div class="flex space-x-3">
                        <a href="{{ route('consultation.result', $consultation->id) }}" 
                           class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition-colors text-center">
                            <i class="fas fa-eye mr-2"></i>
                            Detail
                        </a>
                        <a href="{{ route('consultation.download', $consultation->id) }}" 
                           class="flex-1 bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 transition-colors text-center">
                            <i class="fas fa-download mr-2"></i>
                            PDF
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $consultations->links() }}
            </div>

        @else
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                <i class="fas fa-clipboard-list text-6xl text-gray-300 mb-6"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Belum Ada Riwayat Konsultasi</h3>
                <p class="text-gray-600 mb-8">Anda belum pernah melakukan konsultasi. Mulai konsultasi pertama Anda sekarang.</p>
                <a href="{{ route('consultation.index') }}" 
                   class="inline-block bg-red-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors">
                    <i class="fas fa-stethoscope mr-2"></i>
                    Mulai Konsultasi
                </a>
            </div>
        @endif
    </div>
</div>
@endsection