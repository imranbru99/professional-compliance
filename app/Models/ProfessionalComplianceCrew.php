<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalComplianceCrew extends Model
{
    protected $table = 'b0619_crew';

    protected $fillable = ['crew_name', 'active_crew', 'station_name', 'skill_name', 'emergency_name', 'language_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
