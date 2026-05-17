<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'guest_name',
        'guest_phone',
        'total_price',
        'notes',
    ];

    public function OrderItem(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function approval(): HasMany
    {
        return $this->hasMany(Approval::class, 'order_id');
    }
}
