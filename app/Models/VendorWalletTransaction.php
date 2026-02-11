<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorWalletTransaction extends Model
{
    protected $table = 'vendor_wallet_transactions';

    protected $fillable = [
        'vendor_id',
        'type',
        'amount',
        'reference_type',
        'reference_id',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
