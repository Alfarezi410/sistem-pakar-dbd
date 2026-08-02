@extends('layouts.admin')

@section('title', 'Edit Gejala - Admin Dashboard')
@section('page-title', 'EDIT GEJALA')
@section('page-subtitle', 'Perbarui informasi gejala sistem pakar')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">Form Edit Gejala: {{ $symptom->name }}</h2>
        </div>
        
        <form action="{{ route('admin.symptoms.update', $symptom->id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Kode Gejala</label>
                    <input type="text" name="code" id="code" value="{{ old('code', $symptom->code) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 @error('code') border-red-500 @enderror">
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Gejala</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $symptom->name) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="weight" class="block text-sm font-medium text-gray-700 mb-1">Bobot Certainty Factor (0.0 - 1.0)</label>
                    <input type="number" step="0.01" name="weight" id="weight" value="{{ old('weight', $symptom->weight) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 @error('weight') border-red-500 @enderror">
                    <p class="mt-1 text-xs text-gray-500">Nilai keyakinan pakar terhadap gejala ini (1.0 = Sangat Yakin)</p>
                    @error('weight')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="icon" class="block text-sm font-medium text-gray-700 mb-1">Icon FontAwesome</label>
                        <input type="text" name="icon" id="icon" value="{{ old('icon', $symptom->icon) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500">
                    </div>
                    <div>
                        <label for="color" class="block text-sm font-medium text-gray-700 mb-1">Warna UI</label>
                        <input type="text" name="color" id="color" value="{{ old('color', $symptom->color) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500">
                    </div>
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Keterangan (Opsional)</label>
                    <textarea name="description" id="description" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 @error('description') border-red-500 @enderror">{{ old('description', $symptom->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.symptoms.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="bg-red-600 text-white px-8 py-2 rounded-lg font-semibold hover:bg-red-700 transition-colors">
                    Perbarui Gejala
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
