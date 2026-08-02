<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'required_symptoms', 'optional_symptoms', 'threshold', 'risk_level'];

    protected $casts = [
        'required_symptoms' => 'array',
        'optional_symptoms' => 'array',
    ];
}
