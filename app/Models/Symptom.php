<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Symptom extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'weight', 'description', 'icon', 'color'];
}
