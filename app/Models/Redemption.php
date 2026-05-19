<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redemption extends Model
{
    protected $fillable = [
        'customer_id',
        'reward_id',
        'point_cost',
        'status',
        'redeem_timestamp',
        'decided_by',
        'decided_at',
    ];

    protected $casts = [
        'redeem_timestamp' => 'datetime',
        'decided_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function reward()
    {
        return $this->belongsTo(Reward::class);
    }

    public function decider()
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
