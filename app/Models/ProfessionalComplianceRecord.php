<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalComplianceRecord extends Model
{
    protected $table = 'b0619_record';

    protected $fillable = ['control_name', 'rule_ref', 'finding_count', 'priority_band', 'window_end', 'sequence_no'];

    protected $casts = ['window_end' => 'datetime'];
}
