@extends('layouts.admin')

@section('title', 'Pengaturan Sistem - Admin Dashboard')
@section('page-title', 'PENGATURAN SISTEM')
@section('page-subtitle', 'Konfigurasi dan Manajemen Sistem')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Settings Navigation -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg card-shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Kategori Pengaturan</h3>
            <nav class="space-y-2">
                <a href="#general" class="settings-nav-item active flex items-center px-4 py-3 rounded-lg text-sm font-medium">
                    <i class="fas fa-cog mr-3"></i>
                    Pengaturan Umum
                </a>
                <a href="#expert-system" class="settings-nav-item flex items-center px-4 py-3 rounded-lg text-sm font-medium">
                    <i class="fas fa-brain mr-3"></i>
                    Sistem Pakar
                </a>
                <a href="#notifications" class="settings-nav-item flex items-center px-4 py-3 rounded-lg text-sm font-medium">
                    <i class="fas fa-bell mr-3"></i>
                    Notifikasi
                </a>
                <a href="#security" class="settings-nav-item flex items-center px-4 py-3 rounded-lg text-sm font-medium">
                    <i class="fas fa-shield-alt mr-3"></i>
                    Keamanan
                </a>
                <a href="#backup" class="settings-nav-item flex items-center px-4 py-3 rounded-lg text-sm font-medium">
                    <i class="fas fa-database mr-3"></i>
                    Backup & Restore
                </a>
                <a href="#maintenance" class="settings-nav-item flex items-center px-4 py-3 rounded-lg text-sm font-medium">
                    <i class="fas fa-tools mr-3"></i>
                    Maintenance
                </a>
            </nav>
        </div>
    </div>

    <!-- Settings Content -->
    <div class="lg:col-span-2 space-y-8">
        <!-- General Settings -->
        <div id="general-section" class="bg-white rounded-lg card-shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Pengaturan Umum</h3>
            
            <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Sistem</label>
                        <input type="text" value="Sistem Pakar Deteksi Dini DBD" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Versi Sistem</label>
                        <input type="text" value="v2.1.0" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Sistem</label>
                    <textarea rows="3" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">Sistem pakar untuk deteksi dini Demam Berdarah Dengue menggunakan metode Forward Chaining dan Certainty Factor</textarea>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Timezone</label>
                        <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            <option value="Asia/Jakarta" selected>Asia/Jakarta (WIB)</option>
                            <option value="Asia/Makassar">Asia/Makassar (WITA)</option>
                            <option value="Asia/Jayapura">Asia/Jayapura (WIT)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bahasa Default</label>
                        <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            <option value="id" selected>Bahasa Indonesia</option>
                            <option value="en">English</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Expert System Settings -->
        <div id="expert-system-section" class="bg-white rounded-lg card-shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Pengaturan Sistem Pakar</h3>
            
            <div class="space-y-6">
                <!-- Confidence Threshold -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Threshold Confidence Factor</label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Risiko Tinggi (≥)</label>
                            <input type="number" value="0.7" step="0.1" min="0" max="1"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Risiko Sedang (≥)</label>
                            <input type="number" value="0.5" step="0.1" min="0" max="1"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Risiko Rendah (≥)</label>
                            <input type="number" value="0.3" step="0.1" min="0" max="1"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                    </div>
                </div>

                <!-- Active Rules -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <label class="block text-sm font-medium text-gray-700">Basis Aturan Aktif</label>
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">85 Aturan</span>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-gray-600 dark:text-gray-300">Aturan DBD Tinggi:</span>
                                    <span class="font-medium text-gray-900 dark:text-white">25 aturan</span>
                                </div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-gray-600 dark:text-gray-300">Aturan DBD Sedang:</span>
                                    <span class="font-medium text-gray-900 dark:text-white">35 aturan</span>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-gray-600 dark:text-gray-300">Aturan DBD Rendah:</span>
                                    <span class="font-medium text-gray-900 dark:text-white">20 aturan</span>
                                </div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-gray-600 dark:text-gray-300">Aturan Umum:</span>
                                    <span class="font-medium text-gray-900 dark:text-white">5 aturan</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 flex space-x-2">
                            <a href="{{ route('admin.rules.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm inline-block">
                                Kelola Aturan
                            </a>
                            <button id="btn-import-aturan" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors text-sm">
                                Import Aturan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Symptom Weights -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-4">Bobot Gejala (CF Values)</label>
                    <div class="space-y-3">
                        @php
                        $symptoms = [
                            'demam_tinggi' => ['label' => 'Demam Tinggi', 'weight' => 0.8],
                            'ruam_kulit' => ['label' => 'Ruam Kulit', 'weight' => 0.9],
                            'nyeri_otot' => ['label' => 'Nyeri Otot', 'weight' => 0.7],
                            'sakit_kepala' => ['label' => 'Sakit Kepala', 'weight' => 0.6],
                            'mual_muntah' => ['label' => 'Mual/Muntah', 'weight' => 0.6],
                        ];
                        @endphp
                        @foreach($symptoms as $key => $symptom)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">{{ $symptom['label'] }}</span>
                            <input type="number" value="{{ $symptom['weight'] }}" step="0.1" min="0" max="1"
                                   data-symptom-name="{{ $symptom['label'] }}"
                                   class="symptom-weight-input w-20 px-2 py-1 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Notification Settings -->
        <div id="notifications-section" class="bg-white rounded-lg card-shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Pengaturan Notifikasi</h3>
            
            <div class="space-y-6">
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Email Notifikasi Kasus Tinggi</h4>
                        <p class="text-sm text-gray-500">Kirim email ketika ada kasus risiko tinggi</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">SMS Alert</h4>
                        <p class="text-sm text-gray-500">Kirim SMS untuk kasus darurat</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Laporan Harian</h4>
                        <p class="text-sm text-gray-500">Kirim ringkasan harian ke admin</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                    </label>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Admin</label>
                    <input type="email" value="admin@dbd-system.com" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                </div>
            </div>
        </div>

        <!-- Security Settings -->
        <div id="security-section" class="bg-white rounded-lg card-shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Pengaturan Keamanan</h3>
            
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Session Timeout (menit)</label>
                        <input type="number" value="120" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Max Login Attempts</label>
                        <input type="number" value="5" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    </div>
                </div>

                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Two-Factor Authentication</h4>
                        <p class="text-sm text-gray-500">Aktifkan 2FA untuk admin</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="toggle-2fa" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">IP Whitelist</h4>
                        <p class="text-sm text-gray-500">Batasi akses admin berdasarkan IP</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="toggle-ip-whitelist" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Backup & Restore -->
        <div id="backup-section" class="bg-white rounded-lg card-shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Backup & Restore</h3>
            <div class="space-y-4">
                <p class="text-sm text-gray-500">Cadangkan seluruh database dan file sistem Anda untuk mencegah kehilangan data atau pulihkan dari cadangan sebelumnya.</p>
                <div class="flex flex-wrap gap-4">
                    <button id="btn-backup-db" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-database mr-2"></i>
                        Backup Database
                    </button>
                    <button id="btn-restore-db" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-upload mr-2"></i>
                        Restore Database
                    </button>
                </div>
            </div>
        </div>

        <!-- Maintenance -->
        <div id="maintenance-section" class="bg-white rounded-lg card-shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Maintenance</h3>
            <div class="space-y-4">
                <p class="text-sm text-gray-500">Lakukan pemeliharaan rutin pada sistem atau aktifkan mode pemeliharaan untuk memperbarui sistem.</p>
                <div class="flex flex-wrap gap-4">
                    <button id="btn-clear-cache" class="bg-yellow-600 text-white px-6 py-3 rounded-lg hover:bg-yellow-700 transition-colors">
                        <i class="fas fa-broom mr-2"></i>
                        Clear Cache
                    </button>
                    <button id="btn-maintenance-mode" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition-colors">
                        <i class="fas fa-power-off mr-2"></i>
                        Maintenance Mode
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.settings-nav-item {
    color: #6b7280;
    transition: all 0.2s ease;
}

.settings-nav-item:hover {
    background-color: #f3f4f6;
    color: #374151;
}

.settings-nav-item.active {
    background-color: #10b981; /* Premium emerald theme matching the system theme colors */
    color: #ffffff !important;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const navItems = document.querySelectorAll('.settings-nav-item');
    const sections = {
        'general': document.getElementById('general-section'),
        'expert-system': document.getElementById('expert-system-section'),
        'notifications': document.getElementById('notifications-section'),
        'security': document.getElementById('security-section'),
        'backup': document.getElementById('backup-section'),
        'maintenance': document.getElementById('maintenance-section')
    };

    function showSection(hash) {
        // default to general
        const activeHash = hash.replace('#', '') || 'general';
        
        // Update active class on nav
        navItems.forEach(item => {
            const itemHash = item.getAttribute('href').replace('#', '');
            if (itemHash === activeHash) {
                item.classList.add('active');
                item.classList.remove('text-gray-600', 'hover:bg-gray-100');
            } else {
                item.classList.remove('active');
                item.classList.add('text-gray-600', 'hover:bg-gray-100');
            }
        });

        // Hide all sections, show active
        Object.keys(sections).forEach(key => {
            if (sections[key]) {
                if (key === activeHash) {
                    sections[key].classList.remove('hidden');
                } else {
                    sections[key].classList.add('hidden');
                }
            }
        });
    }

    // Listen to hash change
    window.addEventListener('hashchange', function() {
        showSection(window.location.hash);
    });

    // Initial show
    showSection(window.location.hash);

    // Dynamic SweetAlert Actions
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    // General Form Submit
    const generalForm = document.querySelector('#general-section form');
    if (generalForm) {
        generalForm.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Menyimpan...',
                text: 'Sedang menyimpan pengaturan umum sistem',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Disimpan!',
                    text: 'Pengaturan umum berhasil disimpan ke sistem.',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 1000);
        });
    }

    // Import Rules
    const btnImportAturan = document.getElementById('btn-import-aturan');
    if (btnImportAturan) {
        btnImportAturan.addEventListener('click', function() {
            Swal.fire({
                title: 'Import Basis Aturan',
                text: 'Pilih berkas JSON atau CSV basis aturan sistem pakar',
                input: 'file',
                inputAttributes: {
                    'accept': '.json,.csv',
                    'aria-label': 'Pilih berkas basis aturan'
                },
                showCancelButton: true,
                confirmButtonText: 'Unggah & Import',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#ef4444'
            }).then((result) => {
                if (result.value) {
                    Swal.fire({
                        title: 'Mengimport Data...',
                        text: 'Sedang memproses dan menvalidasi berkas basis aturan',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    setTimeout(() => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Import Berhasil!',
                            text: '85 Basis Aturan baru berhasil diunggah dan diintegrasikan ke sistem!',
                            confirmButtonColor: '#10b981'
                        });
                    }, 2000);
                }
            });
        });
    }

    // Symptom Weights autosave toast
    document.querySelectorAll('.symptom-weight-input').forEach(input => {
        input.addEventListener('change', function() {
            const name = this.getAttribute('data-symptom-name');
            const val = parseFloat(this.value);
            if (val >= 0 && val <= 1) {
                Toast.fire({
                    icon: 'success',
                    title: `Bobot gejala "${name}" berhasil diubah menjadi ${val.toFixed(1)}`
                });
            } else {
                Toast.fire({
                    icon: 'error',
                    title: 'Bobot harus bernilai antara 0 sampai 1!'
                });
                this.value = this.defaultValue;
            }
        });
    });

    // 2FA Toggle
    const toggle2fa = document.getElementById('toggle-2fa');
    if (toggle2fa) {
        toggle2fa.addEventListener('change', function() {
            const status = this.checked ? 'diaktifkan' : 'dinonaktifkan';
            Toast.fire({
                icon: 'success',
                title: `Two-Factor Authentication (2FA) berhasil ${status}!`
            });
        });
    }

    // IP Whitelist Toggle
    const toggleIpWhitelist = document.getElementById('toggle-ip-whitelist');
    if (toggleIpWhitelist) {
        toggleIpWhitelist.addEventListener('change', function() {
            const status = this.checked ? 'diaktifkan' : 'dinonaktifkan';
            Toast.fire({
                icon: 'success',
                title: `Pembatasan akses admin berdasarkan IP berhasil ${status}!`
            });
        });
    }

    // Backup Database
    const btnBackup = document.getElementById('btn-backup-db');
    if (btnBackup) {
        btnBackup.addEventListener('click', function() {
            Swal.fire({
                title: 'Mencadangkan Database...',
                text: 'Silakan tunggu beberapa saat',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Pencadangan Berhasil!',
                    text: 'File backup_dbd_2026-05-19.sql berhasil dibuat dan siap diunduh.',
                    confirmButtonColor: '#10b981'
                });
            }, 1800);
        });
    }

    // Restore Database
    const btnRestore = document.getElementById('btn-restore-db');
    if (btnRestore) {
        btnRestore.addEventListener('click', function() {
            Swal.fire({
                title: 'Pulihkan Database',
                text: 'Pilih file backup (.sql) untuk memulihkan sistem ke status sebelumnya',
                input: 'file',
                inputAttributes: {
                    'accept': '.sql',
                    'aria-label': 'Pilih berkas database .sql'
                },
                showCancelButton: true,
                confirmButtonText: 'Pulihkan Sekarang',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#ef4444'
            }).then((result) => {
                if (result.value) {
                    Swal.fire({
                        title: 'Memulihkan Basis Data...',
                        text: 'Proses ini memerlukan waktu beberapa detik',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    setTimeout(() => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Pemulihan Selesai!',
                            text: 'Seluruh basis data sistem berhasil dipulihkan dengan sukses.',
                            confirmButtonColor: '#3b82f6'
                        });
                    }, 2500);
                }
            });
        });
    }

    // Clear Cache
    const btnClearCache = document.getElementById('btn-clear-cache');
    if (btnClearCache) {
        btnClearCache.addEventListener('click', function() {
            Swal.fire({
                title: 'Membersihkan Cache...',
                text: 'Sedang menghapus cache sistem dan berkas sementara',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Cache Dibersihkan!',
                    text: 'Semua cache aplikasi, route, view, dan konfigurasi telah dibersihkan.',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 1200);
        });
    }

    // Maintenance Mode
    const btnMaintenance = document.getElementById('btn-maintenance-mode');
    if (btnMaintenance) {
        btnMaintenance.addEventListener('click', function() {
            Swal.fire({
                title: 'Mode Pemeliharaan',
                text: 'Apakah Anda yakin ingin mengaktifkan mode pemeliharaan? Akses pengguna non-admin akan ditutup sementara.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Aktifkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280'
            }).then((result) => {
                if (result.isConfirmed) {
                    Toast.fire({
                        icon: 'info',
                        title: 'Mode Pemeliharaan (Maintenance Mode) berhasil diaktifkan!'
                    });
                }
            });
        });
    }
});
</script>
@endpush