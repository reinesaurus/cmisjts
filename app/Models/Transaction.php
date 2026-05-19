<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transactions';

    protected $primaryKey = 'id';

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'handled_by',
        'notes',
        'created_by',
        'transaction_date',
        'total_purchased',
        'points_earned',
        'status',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
        'total_purchased' => 'decimal:2',
        'points_earned' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function getStatusNameAttribute()
    {
        return match ($this->status) {
            'VALID' => 'Valid',
            'ARCHIVED' => 'Arsip',
            default => '-',
        };
    }
}
