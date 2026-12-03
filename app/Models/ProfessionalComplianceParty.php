<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalComplianceParty extends Model
{
    protected $table = 'b0619_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'channel_name', 'quantity_count', 'balance_due'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
