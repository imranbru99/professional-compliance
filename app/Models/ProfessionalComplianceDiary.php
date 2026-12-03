<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalComplianceDiary extends Model
{
    protected $table = 'b0619_diary';

    protected $fillable = ['owner_name', 'entry_body', 'attachment_ref', 'cost_impact', 'happened_on', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
