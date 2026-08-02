<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_data',
        'result',
        'session_id'
    ];

    protected $casts = [
        'user_data' => 'array',
        'result' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRiskLevelAttribute()
    {
        return $this->result['risk_level'] ?? 'unknown';
    }

    public function getConfidenceAttribute()
    {
        return $this->result['confidence'] ?? 0;
    }

    public function getDiagnosisAttribute()
    {
        return $this->result['diagnosis'] ?? 'Tidak dapat menentukan';
    }
}