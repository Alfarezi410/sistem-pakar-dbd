@extends('layouts.admin')

@section('title', 'Basis Aturan - Admin Dashboard')
@section('page-title', 'BASIS ATURAN (RULES)')
@section('page-subtitle', 'Kelola aturan diagnosis sistem pakar')

@section('content')
<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-800">Daftar Aturan</h2>
        <a href="{{ route('admin.rules.create') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Tambah Aturan
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase tracking-wider">Nama Aturan</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase tracking-wider">Gejala Wajib</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase tracking-wider">Ambang Batas</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase tracking-wider">Tingkat Risiko</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($rules as $rule)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $rule->name }}</div>
                        <div class="text-xs text-gray-500 font-mono">{{ $rule->code }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1">
                            @foreach($rule->required_symptoms as $symCode)
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-0.5 rounded">{{ $symCode }}</span>
                            @endforeach
                            @if(empty($rule->required_symptoms))
                                <span class="text-gray-400 text-xs italic">Tanpa syarat wajib</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-gray-800">{{ $rule->threshold }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $rule->risk_level == 'tinggi' ? 'bg-red-100 text-red-800' : '' }}
                            {{ $rule->risk_level == 'sedang' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $rule->risk_level == 'rendah' ? 'bg-green-100 text-green-800' : '' }}">
                            {{ strtoupper($rule->risk_level) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.rules.edit', $rule->id) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 p-2 rounded-lg transition-colors">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.rules.destroy', $rule->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus aturan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 p-2 rounded-lg transition-colors">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                        <i class="fas fa-info-circle mb-2 text-2xl"></i>
                        <p>Belum ada data aturan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
