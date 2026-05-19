<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';

    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'membership_tier_id',
        'category',
        'phone_number',
        'address',
        'notes',
        'points_balance',
        'status',
    ];

    protected $casts = [
        'points_balance' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function membershipTier()
    {
        return $this->belongsTo(MembershipTier::class, 'membership_tier_id', 'id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'customer_id', 'id');
    }

    public function redemptions()
    {
        return $this->hasMany(Redemption::class, 'customer_id', 'id');
    }

    public function getCategoryNameAttribute()
    {
        return match ($this->category) {
            'INDIVIDU' => 'Individu',
            'BADAN_USAHA' => 'Badan Usaha',
            default => '-',
        };
    }

    public function getStatusNameAttribute()
    {
        return match ($this->status) {
            'ACTIVE' => 'Aktif',
            'INACTIVE' => 'Tidak Aktif',
            default => '-',
        };
    }
}
