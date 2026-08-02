<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpertSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $symptoms = [
            ['code' => 'demam_tinggi', 'name' => 'Demam Tinggi (>38°C)', 'weight' => 0.8, 'icon' => 'fas fa-thermometer-full', 'color' => 'red'],
            ['code' => 'sakit_kepala', 'name' => 'Sakit Kepala', 'weight' => 0.6, 'icon' => 'fas fa-head-side-virus', 'color' => 'orange'],
            ['code' => 'nyeri_otot', 'name' => 'Nyeri Otot', 'weight' => 0.7, 'icon' => 'fas fa-dumbbell', 'color' => 'blue'],
            ['code' => 'mual_muntah', 'name' => 'Mual/Muntah', 'weight' => 0.6, 'icon' => 'fas fa-dizzy', 'color' => 'green'],
            ['code' => 'ruam_kulit', 'name' => 'Ruam Kulit', 'weight' => 0.9, 'icon' => 'fas fa-allergies', 'color' => 'purple'],
            ['code' => 'nyeri_perut', 'name' => 'Nyeri Perut', 'weight' => 0.5, 'icon' => 'fas fa-hand-holding-medical', 'color' => 'yellow'],
            ['code' => 'diare', 'name' => 'Diare', 'weight' => 0.4, 'icon' => 'fas fa-toilet', 'color' => 'brown'],
            ['code' => 'batuk', 'name' => 'Batuk', 'weight' => 0.3, 'icon' => 'fas fa-lungs', 'color' => 'teal'],
            ['code' => 'pilek', 'name' => 'Pilek', 'weight' => 0.2, 'icon' => 'fas fa-head-side-cough', 'color' => 'cyan'],
            ['code' => 'sesak_napas', 'name' => 'Sesak Napas', 'weight' => 0.7, 'icon' => 'fas fa-lungs-virus', 'color' => 'red'],
            ['code' => 'pusing', 'name' => 'Pusing', 'weight' => 0.5, 'icon' => 'fas fa-dizzy', 'color' => 'indigo'],
            ['code' => 'lemas', 'name' => 'Lemas/Lelah', 'weight' => 0.6, 'icon' => 'fas fa-tired', 'color' => 'gray'],
            ['code' => 'kehilangan_nafsu_makan', 'name' => 'Kehilangan Nafsu Makan', 'weight' => 0.5, 'icon' => 'fas fa-utensils', 'color' => 'pink'],
            ['code' => 'nyeri_sendi', 'name' => 'Nyeri Sendi', 'weight' => 0.6, 'icon' => 'fas fa-bone', 'color' => 'lime'],
            ['code' => 'bintik_merah', 'name' => 'Bintik Merah di Kulit', 'weight' => 0.9, 'icon' => 'fas fa-circle', 'color' => 'red'],
        ];

        foreach ($symptoms as $symptom) {
            \App\Models\Symptom::updateOrCreate(['code' => $symptom['code']], $symptom);
        }

        $rules = [
            [
                'code' => 'dbd_tinggi',
                'name' => 'Kemungkinan DBD Tinggi',
                'required_symptoms' => ['demam_tinggi', 'ruam_kulit'],
                'optional_symptoms' => ['sakit_kepala', 'nyeri_otot', 'mual_muntah', 'bintik_merah'],
                'threshold' => 0.7,
                'risk_level' => 'tinggi'
            ],
            [
                'code' => 'dbd_sedang',
                'name' => 'Kemungkinan DBD Sedang',
                'required_symptoms' => ['demam_tinggi'],
                'optional_symptoms' => ['sakit_kepala', 'nyeri_otot', 'mual_muntah', 'lemas'],
                'threshold' => 0.5,
                'risk_level' => 'sedang'
            ],
            [
                'code' => 'dbd_rendah',
                'name' => 'Kemungkinan DBD Rendah',
                'required_symptoms' => [],
                'optional_symptoms' => ['demam_tinggi', 'sakit_kepala', 'lemas'],
                'threshold' => 0.3,
                'risk_level' => 'rendah'
            ],
        ];

        foreach ($rules as $rule) {
            \App\Models\Rule::updateOrCreate(['code' => $rule['code']], $rule);
        }
    }
}
