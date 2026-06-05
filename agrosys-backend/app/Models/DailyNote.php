<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyNote extends Model
{
    use HasFactory;

    // Mengizinkan pengisian kolom secara massal (Mass Assignment)
    protected $fillable = [
        'plant_id',
        'image_path',
        'note_text',
        'date_recorded',
        'tags',
    ];
}