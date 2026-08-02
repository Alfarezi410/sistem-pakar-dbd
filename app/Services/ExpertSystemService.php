<?php

namespace App\Services;

use App\Models\Symptom;
use App\Models\Rule;

class ExpertSystemService
{
    protected $symptoms;
    protected $rules;

    public function __construct()
    {
        // Cache symptoms for performance in a single request
        $this->symptoms = Symptom::all()->pluck('weight', 'code')->toArray();
        $this->rules = Rule::all();
    }

    public function analyze($data)
    {
        $symptoms = $data['symptoms'] ?? [];
        $personalData = $data['personal_data'] ?? [];
        
        // Hitung CF untuk setiap gejala
        $cfValues = [];
        $totalCf = 0;
        
        foreach ($symptoms as $symptom => $severity) {
            if (isset($this->symptoms[$symptom])) {
                $baseCf = $this->symptoms[$symptom];
                
                // Adjust CF berdasarkan tingkat keparahan
                $severityMultiplier = match($severity) {
                    'ringan' => 0.5,
                    'sedang' => 0.7,
                    'berat' => 1.0,
                    default => 0.5
                };
                
                $cfValues[$symptom] = $baseCf * $severityMultiplier;
                $totalCf += $cfValues[$symptom];
            }
        }

        // Tentukan diagnosis berdasarkan rules
        $diagnosis = $this->determineDiagnosis($symptoms, $cfValues);
        
        // Generate rekomendasi
        $recommendations = $this->generateRecommendations($diagnosis, $personalData);
        
        return [
            'diagnosis' => $diagnosis['label'],
            'risk_level' => $diagnosis['risk'],
            'confidence' => round($diagnosis['confidence'] * 100, 1),
            'cf_values' => $cfValues,
            'symptoms_analyzed' => $symptoms,
            'recommendations' => $recommendations,
            'warning_signs' => $this->getWarningSignsPresent($symptoms),
            'analyzed_at' => now()->toISOString(),
        ];
    }

    private function determineDiagnosis($symptoms, $cfValues)
    {
        // Urutkan rules berdasarkan threshold tertinggi atau risk level
        $sortedRules = $this->rules->sortByDesc('threshold');

        foreach ($sortedRules as $rule) {
            $ruleResult = $this->checkRule($rule, $symptoms, $cfValues);
            if ($ruleResult['matches']) {
                $confidenceBoost = match($rule->risk_level) {
                    'tinggi' => 0.2,
                    'sedang' => 0.1,
                    default => 0
                };

                $maxConfidence = match($rule->risk_level) {
                    'tinggi' => 0.95,
                    'sedang' => 0.8,
                    default => 0.6
                };

                return [
                    'label' => $rule->name,
                    'risk' => $rule->risk_level,
                    'confidence' => min($maxConfidence, $ruleResult['averageCf'] + $confidenceBoost)
                ];
            }
        }
        
        // Hitung fallback confidence jika tidak ada rule yang cocok
        $totalCf = collect($cfValues)->sum();
        $normalizedCf = count($symptoms) > 0 ? $totalCf / count($symptoms) : 0;

        return [
            'label' => 'Bukan DBD',
            'risk' => 'rendah',
            'confidence' => max(0.1, 1 - $normalizedCf)
        ];
    }

    private function checkRule($rule, $symptoms, $cfValues)
    {
        // Check required symptoms
        $requiredSymptoms = $rule->required_symptoms ?? [];
        foreach ($requiredSymptoms as $requiredSymptom) {
            if (!isset($symptoms[$requiredSymptom])) {
                return [
                    'matches' => false,
                    'averageCf' => 0
                ];
            }
        }
        
        // Calculate total CF for required symptoms
        $requiredCf = 0;
        $requiredCount = 0;
        
        foreach ($requiredSymptoms as $symptom) {
            if (isset($cfValues[$symptom])) {
                $requiredCf += $cfValues[$symptom];
                $requiredCount++;
            }
        }
        
        $optionalSymptoms = $rule->optional_symptoms ?? [];
        
        if ($requiredCount === 0) {
            // If no required symptoms are defined (like in dbd_rendah),
            // calculate average of present optional symptoms
            $optionalCf = 0;
            $optionalCount = 0;
            foreach ($optionalSymptoms as $symptom) {
                if (isset($cfValues[$symptom])) {
                    $optionalCf += $cfValues[$symptom];
                    $optionalCount++;
                }
            }
            $averageCf = $optionalCount > 0 ? $optionalCf / $optionalCount : 0;
        } else {
            // Base CF is the average of required symptoms
            $baseCf = $requiredCf / $requiredCount;
            
            // Optional symptoms act as positive booster, NEVER diluting or dragging down the baseline
            $optionalBonus = 0;
            foreach ($optionalSymptoms as $symptom) {
                if (isset($cfValues[$symptom])) {
                    $optionalBonus += ($cfValues[$symptom] * 0.08); // Each optional symptom adds small bonus
                }
            }
            
            $averageCf = min(1.0, $baseCf + $optionalBonus);
        }
        
        return [
            'matches' => $averageCf >= $rule->threshold,
            'averageCf' => $averageCf
        ];
    }

    private function generateRecommendations($diagnosis, $personalData)
    {
        $recommendations = [];
        
        switch ($diagnosis['risk']) {
            case 'tinggi':
                $recommendations = [
                    'Segera konsultasi ke dokter atau rumah sakit terdekat',
                    'Perbanyak minum air putih dan cairan elektrolit',
                    'Istirahat total dan hindari aktivitas berat',
                    'Monitor suhu tubuh secara berkala',
                    'Jangan konsumsi obat aspirin atau ibuprofen',
                    'Perhatikan tanda-tanda bahaya seperti muntah terus-menerus atau sesak napas'
                ];
                break;
                
            case 'sedang':
                $recommendations = [
                    'Disarankan untuk konsultasi ke dokter',
                    'Perbanyak minum air putih',
                    'Istirahat yang cukup',
                    'Monitor gejala dan suhu tubuh',
                    'Konsumsi makanan bergizi',
                    'Segera ke dokter jika gejala memburuk'
                ];
                break;
                
            case 'rendah':
                $recommendations = [
                    'Tetap waspada dan monitor gejala',
                    'Perbanyak minum air putih',
                    'Istirahat yang cukup',
                    'Konsumsi makanan bergizi',
                    'Lakukan pencegahan gigitan nyamuk',
                    'Konsultasi ke dokter jika gejala berlanjut'
                ];
                break;
                
            default:
                $recommendations = [
                    'Lakukan pencegahan DBD dengan 3M Plus',
                    'Jaga kebersihan lingkungan',
                    'Gunakan kelambu saat tidur',
                    'Konsultasi ke dokter jika ada gejala mencurigakan'
                ];
        }
        
        return $recommendations;
    }

    private function getWarningSignsPresent($symptoms)
    {
        $warningSymptoms = ['ruam_kulit', 'bintik_merah', 'sesak_napas', 'nyeri_perut'];
        $present = [];
        
        foreach ($warningSymptoms as $symptom) {
            if (isset($symptoms[$symptom])) {
                $present[] = $symptom;
            }
        }
        
        return $present;
    }
}