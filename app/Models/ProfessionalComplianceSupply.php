<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalComplianceSupply extends Model
{
    protected $table = 'b0619_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'last_cost', 'preferred', 'contact_name'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
