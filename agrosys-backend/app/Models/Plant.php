<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    use HasFactory;

    // Menentukan kolom mana saja yang boleh diisi melalui API
    protected $fillable = [
        'user_id', 
        'plant_name', 
        'ai_description', 
        'ai_tips'
    ];
}