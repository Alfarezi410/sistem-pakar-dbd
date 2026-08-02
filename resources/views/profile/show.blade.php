@extends('layouts.app')

@section('title', 'Profil Saya - Sistem Pakar DBD')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Profil Saya</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left: Profile Information -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-red-600 to-red-800 px-6 py-12 text-center">
                        <div class="inline-block w-24 h-24 rounded-full bg-white text-red-600 flex items-center justify-center text-4xl font-bold mb-4 border-4 border-red-500 shadow-lg">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <h2 class="text-xl font-bold text-white">{{ $user->name }}</h2>
                        <p class="text-red-100 text-sm mt-1">{{ $user->email }}</p>
                    </div>

                    <div class="p-6">
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all outline-none" required>
                                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all outline-none" required>
                                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all outline-none">
                                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Umur</label>
                                        <input type="number" name="age" value="{{ old('age', $user->age) }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all outline-none">
                                        @error('age') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                                        <select name="gender" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all outline-none">
                                            <option value="">Pilih</option>
                                            <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                        @error('gender') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                                    <textarea name="address" rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all outline-none">{{ old('address', $user->address) }}</textarea>
                                    @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <hr class="my-6 border-gray-100">
                                <div class="bg-gray-50 p-4 rounded-xl">
                                    <p class="text-xs text-gray-500 mb-3 italic">Biarkan kosong jika tidak ingin mengubah password.</p>
                                    <div class="space-y-3">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                                            <input type="password" name="password" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all outline-none">
                                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                                            <input type="password" name="password_confirmation" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all outline-none">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="w-full mt-6 bg-red-600 text-white font-bold py-3 rounded-xl hover:bg-red-700 shadow-lg hover:shadow-red-500/30 transition-all transform hover:-translate-y-1">
                                Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right: Consultation History -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                    <div class="px-6 py-6 border-b border-gray-50 flex items-center justify-between bg-gray-50">
                        <h3 class="text-xl font-bold text-gray-900">Riwayat Konsultasi</h3>
                        <a href="{{ route('consultation.index') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700 transition-all shadow-md">
                            Konsultasi Baru
                        </a>
                    </div>
                    
                    <div class="p-0">
                        @if($consultations->isEmpty())
                            <div class="p-12 text-center">
                                <div class="inline-block p-4 bg-red-50 rounded-full mb-4">
                                    <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                    </svg>
                                </div>
                                <p class="text-gray-500 text-lg">Belum ada riwayat konsultasi.</p>
                                <p class="text-gray-400 text-sm mt-1">Hasil deteksi dini Anda akan muncul di sini.</p>
                            </div>
                        @else
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-100">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Diagnosis</th>
                                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Keyakinan</th>
                                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tindakan</th>
                                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($consultations as $consultation)
                                            <tr class="hover:bg-red-50/30 transition-all">
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm font-medium text-gray-900">{{ $consultation->created_at->format('d M Y') }}</div>
                                                    <div class="text-xs text-gray-500">{{ $consultation->created_at->format('H:i') }} WIB</div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    @php
                                                        $riskLevel = $consultation->result['risk_level'] ?? 'rendah';
                                                        $badgeColors = match($riskLevel) {
                                                            'tinggi' => 'bg-red-100 text-red-700 border-red-200',
                                                            'sedang' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                                            'rendah' => 'bg-green-100 text-green-700 border-green-200',
                                                            default => 'bg-gray-100 text-gray-700 border-gray-200'
                                                        };
                                                    @endphp
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $badgeColors }}">
                                                        {{ strtoupper($consultation->result['diagnosis'] ?? 'Tidak Diketahui') }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mr-2 w-16">
                                                            <div class="bg-red-600 h-1.5 rounded-full" style="width: {{ $consultation->result['confidence'] ?? 0 }}%"></div>
                                                        </div>
                                                        <span class="text-sm font-bold text-gray-700">{{ $consultation->result['confidence'] ?? 0 }}%</span>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <span class="text-xs font-medium text-gray-600">
                                                        {{ match($riskLevel) {
                                                            'tinggi' => 'Segera ke RS',
                                                            'sedang' => 'Pantau Gejala',
                                                            'rendah' => 'Istirahat & Cairan',
                                                            default => '-'
                                                        } }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                                    <div class="flex items-center justify-center space-x-2">
                                                        <a href="{{ route('consultation.result', $consultation->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Lihat Detail">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('consultation.download', $consultation->id) }}" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-all" title="Unduh PDF">
                                                            <i class="fas fa-file-pdf"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                                {{ $consultations->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
