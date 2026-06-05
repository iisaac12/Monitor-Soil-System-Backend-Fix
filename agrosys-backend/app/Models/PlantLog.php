<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlantLog extends Model
{
  protected $fillable = ['plant_name', 'analysis_result'];
}
