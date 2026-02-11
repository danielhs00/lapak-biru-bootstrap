<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorBankAccount extends Model
{
    protected $table = 'vendor_bank_accounts';

    protected $fillable = [
        'vendor_id',
        'bank_name',
        'account_name',
        'account_number',
        'is_default',
    ];

    protected $casts = [
        'is_default'    => 'boolean',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function payouts()
    {
        return $this->hasMany(Payout::class, 'bank_account_id');
    }
}
