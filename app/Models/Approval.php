<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Approval extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'order_id',
        'approved_by',
        'status',
        'note',
        'approved_at'
    ];

    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function Order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
