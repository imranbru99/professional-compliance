<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalComplianceCash extends Model
{
    protected $table = 'b0619_cash';

    protected $fillable = ['money_title', 'paid_amount', 'method_name', 'money_state', 'chase_on', 'approved_flag'];

    protected $casts = ['paid_amount' => 'decimal:2', 'chase_on' => 'date', 'approved_flag' => 'boolean'];
}
