<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_phone',
        'customer_email',
        'shipping_address',
        'status',
        'payment_status',
        'subtotal',
        'shipping_cost',
        'discount_total',
        'grand_total',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }

    public function itemsForVendor(int $vendorId)
    {
        return $this->items()->where('vendor_id', $vendorId);
    }
}
