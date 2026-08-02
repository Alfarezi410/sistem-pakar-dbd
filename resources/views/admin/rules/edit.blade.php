@extends('layouts.admin')

@section('title', 'Edit Aturan - Admin Dashboard')
@section('page-title', 'EDIT ATURAN')
@section('page-subtitle', 'Perbarui logika diagnosis sistem pakar')

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('admin.rules.update', $rule->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Basic Info -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Aturan</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Kode Aturan</label>
                            <input type="text" name="code" id="code" value="{{ old('code', $rule->code) }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500">
                        </div>
                        
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Aturan</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $rule->name) }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500">
                        </div>
                        
                        <div>
                            <label for="risk_level" class="block text-sm font-medium text-gray-700 mb-1">Tingkat Risiko</label>
                            <select name="risk_level" id="risk_level" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500">
                                <option value="rendah" {{ $rule->risk_level == 'rendah' ? 'selected' : '' }}>Rendah</option>
                                <option value="sedang" {{ $rule->risk_level == 'sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="tinggi" {{ $rule->risk_level == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="threshold" class="block text-sm font-medium text-gray-700 mb-1">Ambang Batas (0.0 - 1.0)</label>
                            <input type="number" step="0.01" name="threshold" id="threshold" value="{{ old('threshold', $rule->threshold) }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column: Symptoms Selection -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Pilih Gejala</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Required Symptoms -->
                        <div>
                            <h4 class="text-sm font-bold text-red-600 uppercase mb-3 border-b border-red-100 pb-2">Gejala Wajib (Required)</h4>
                            <div class="space-y-2 max-h-96 overflow-y-auto pr-2">
                                @foreach($symptoms as $symptom)
                                <label class="flex items-center p-2 hover:bg-gray-50 rounded transition-colors cursor-pointer">
                                    <input type="checkbox" name="required_symptoms[]" value="{{ $symptom->code }}" 
                                           {{ in_array($symptom->code, $rule->required_symptoms ?? []) ? 'checked' : '' }}
                                           class="rounded text-red-600 focus:ring-red-500 mr-3">
                                    <div>
                                        <div class="text-sm font-medium text-gray-800">{{ $symptom->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $symptom->code }}</div>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Optional Symptoms -->
                        <div>
                            <h4 class="text-sm font-bold text-blue-600 uppercase mb-3 border-b border-blue-100 pb-2">Gejala Pendukung (Optional)</h4>
                            <div class="space-y-2 max-h-96 overflow-y-auto pr-2">
                                @foreach($symptoms as $symptom)
                                <label class="flex items-center p-2 hover:bg-gray-50 rounded transition-colors cursor-pointer">
                                    <input type="checkbox" name="optional_symptoms[]" value="{{ $symptom->code }}" 
                                           {{ in_array($symptom->code, $rule->optional_symptoms ?? []) ? 'checked' : '' }}
                                           class="rounded text-blue-600 focus:ring-blue-500 mr-3">
                                    <div>
                                        <div class="text-sm font-medium text-gray-800">{{ $symptom->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $symptom->code }}</div>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('admin.rules.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="bg-red-600 text-white px-8 py-2 rounded-lg font-semibold hover:bg-red-700 transition-colors shadow-lg">
                        Perbarui Aturan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
