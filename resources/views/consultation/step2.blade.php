@extends('layouts.app')

@section('title', 'Konsultasi - Input Gejala')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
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
                        <div class="step-active w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold">
                            2
                        </div>
                        <span class="ml-2 text-sm font-medium text-red-600">Gejala</span>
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

        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Pilih Gejala yang Dialami</h1>
                <p class="text-gray-600">Centang gejala yang Anda alami dan pilih tingkat keparahannya</p>
            </div>

            <!-- Search Filter -->
            <div class="mb-6">
                <div class="relative">
                    <input type="text" 
                           id="symptom-search" 
                           placeholder="Cari gejala..."
                           class="w-full px-4 py-3 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    <i class="fas fa-search absolute left-3 top-4 text-gray-400"></i>
                </div>
            </div>

            <form action="{{ route('consultation.process', ['step' => 2]) }}" method="POST" id="symptoms-form">
                @csrf
                
                <!-- Symptoms Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8" id="symptoms-container">
                    @foreach($symptoms as $symptom)
                    <div class="symptom-card border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow" data-symptom="{{ strtolower($symptom->name) }}">
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0">
                                <i class="{{ $symptom->icon ?? 'fas fa-check-circle' }} text-{{ $symptom->color ?? 'red' }}-500 text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" 
                                           name="symptom_check[{{ $symptom->code }}]" 
                                           value="1"
                                           class="symptom-checkbox text-red-600 focus:ring-red-500 rounded"
                                           {{ isset($data['symptoms'][$symptom->code]) ? 'checked' : '' }}>
                                    <span class="ml-2 text-sm font-medium text-gray-900">{{ $symptom->name }}</span>
                                </label>
                                
                                <!-- Severity Selection -->
                                <div class="severity-options mt-3 {{ isset($data['symptoms'][$symptom->code]) ? '' : 'hidden' }}">
                                    <label class="block text-xs text-gray-600 mb-2">Tingkat Keparahan:</label>
                                    <div class="flex space-x-2">
                                        <label class="flex items-center">
                                            <input type="radio" 
                                                   name="symptoms[{{ $symptom->code }}]" 
                                                   value="ringan"
                                                   class="text-green-600 focus:ring-green-500"
                                                   {{ ($data['symptoms'][$symptom->code] ?? '') == 'ringan' ? 'checked' : '' }}>
                                            <span class="ml-1 text-xs text-green-600">Ringan</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" 
                                                   name="symptoms[{{ $symptom->code }}]" 
                                                   value="sedang"
                                                   class="text-yellow-600 focus:ring-yellow-500"
                                                   {{ ($data['symptoms'][$symptom->code] ?? '') == 'sedang' ? 'checked' : '' }}>
                                            <span class="ml-1 text-xs text-yellow-600">Sedang</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" 
                                                   name="symptoms[{{ $symptom->code }}]" 
                                                   value="berat"
                                                   class="text-red-600 focus:ring-red-500"
                                                   {{ ($data['symptoms'][$symptom->code] ?? '') == 'berat' ? 'checked' : '' }}>
                                            <span class="ml-1 text-xs text-red-600">Berat</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                @error('symptoms')
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    </div>
                @enderror

                <!-- Selected Symptoms Summary -->
                <div id="selected-summary" class="mb-6 p-4 bg-blue-50 rounded-lg hidden">
                    <h3 class="text-sm font-semibold text-blue-900 mb-2">Gejala yang Dipilih:</h3>
                    <div id="selected-list" class="text-sm text-blue-800"></div>
                </div>

                <!-- Navigation Buttons -->
                <div class="flex justify-between pt-6">
                    <a href="{{ route('consultation.step', ['step' => 1]) }}" 
                       class="bg-gray-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-600 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                    <button type="submit" 
                            id="next-button"
                            class="bg-red-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
                            disabled>
                        Lanjut ke Konfirmasi
                        <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const symptomCheckboxes = document.querySelectorAll('.symptom-checkbox');
    const nextButton = document.getElementById('next-button');
    const selectedSummary = document.getElementById('selected-summary');
    const selectedList = document.getElementById('selected-list');
    const searchInput = document.getElementById('symptom-search');
    const symptomCards = document.querySelectorAll('.symptom-card');

    // Search functionality
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        symptomCards.forEach(card => {
            const symptomText = card.dataset.symptom;
            if (symptomText.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Handle symptom selection
    symptomCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const severityOptions = this.closest('.symptom-card').querySelector('.severity-options');
            const symptomName = this.name.replace('symptom_check[', '').replace(']', '');
            
            if (this.checked) {
                severityOptions.classList.remove('hidden');
                // Set default to 'sedang' if not already selected
                const radios = severityOptions.querySelectorAll('input[type="radio"]');
                const hasSelected = Array.from(radios).some(radio => radio.checked);
                if (!hasSelected) {
                    radios[1].checked = true; // Select 'sedang' by default
                }
            } else {
                severityOptions.classList.add('hidden');
                // Uncheck all severity radios
                severityOptions.querySelectorAll('input[type="radio"]').forEach(radio => {
                    radio.checked = false;
                });
            }
            
            updateSummary();
            updateNextButton();
        });
    });

    // Handle severity selection
    document.querySelectorAll('input[type="radio"][name^="symptoms"]').forEach(radio => {
        radio.addEventListener('change', function() {
            updateSummary();
        });
    });

    function updateSummary() {
        const selected = [];
        symptomCheckboxes.forEach(checkbox => {
            if (checkbox.checked) {
                const card = checkbox.closest('.symptom-card');
                const label = checkbox.nextElementSibling.textContent;
                const severityRadio = card.querySelector('input[type="radio"]:checked');
                const severity = severityRadio ? severityRadio.value : 'tidak dipilih';
                selected.push(`${label} (${severity})`);
            }
        });

        if (selected.length > 0) {
            selectedList.innerHTML = selected.join(', ');
            selectedSummary.classList.remove('hidden');
        } else {
            selectedSummary.classList.add('hidden');
        }
    }

    function updateNextButton() {
        const hasSelected = Array.from(symptomCheckboxes).some(checkbox => checkbox.checked);
        nextButton.disabled = !hasSelected;
    }

    // Initial check
    updateSummary();
    updateNextButton();

    // Warning modal for dangerous symptoms
    const dangerousSymptoms = ['sesak_napas', 'ruam_kulit', 'bintik_merah'];
    symptomCheckboxes.forEach(checkbox => {
        if (dangerousSymptoms.some(symptom => checkbox.name.includes(symptom))) {
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    showWarningModal();
                }
            });
        }
    });

    function showWarningModal() {
        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
        modal.innerHTML = `
            <div class="bg-white p-6 rounded-lg shadow-lg max-w-md mx-4">
                <div class="flex items-center mb-4">
                    <i class="fas fa-exclamation-triangle text-red-500 text-2xl mr-3"></i>
                    <h3 class="text-lg font-semibold text-red-900">Tanda Bahaya Terdeteksi</h3>
                </div>
                <p class="text-gray-700 mb-4">
                    Gejala yang Anda pilih menunjukkan tanda bahaya. Segera konsultasi ke dokter atau rumah sakit terdekat.
                </p>
                <div class="flex justify-end">
                    <button onclick="this.closest('.fixed').remove()" 
                            class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                        Mengerti
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }
});
</script>
@endpush
@endsection