<?php

namespace App\Models;

use App\Models\MembershipTier;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    protected $table = 'rewards';

    protected $primaryKey = 'id';

    protected $fillable = [
        'reward_name',
        'reward_type',
        'reward_status',
        'description',
        'image_path',
        'point_costs',
        'redeem_amount_limit',
        'per_customer_redeem_limit',
        'redeem_start_at',
        'redeem_end_at',
        'created_by',
    ];

    protected $casts = [
        'point_costs' => 'integer',
        'redeem_amount_limit' => 'integer',
        'per_customer_redeem_limit' => 'integer',
        'redeem_start_at' => 'datetime',
        'redeem_end_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function changeRequests()
    {
        return $this->hasMany(RewardChangeRequest::class, 'reward_id', 'id');
    }

    public function redemptions()
    {
        return $this->hasMany(Redemption::class, 'reward_id', 'id');
    }

    public function eligibleTiers()
    {
        return $this->belongsToMany(
            MembershipTier::class,
            'reward_eligible_tiers',
            'reward_id',
            'membership_tier_id'
        )->withTimestamps();
    }

    public function membershipTiers()
    {
        return $this->belongsToMany(
            MembershipTier::class,
            'reward_eligible_tiers',
            'reward_id',
            'membership_tier_id'
        );
    }

    public function getTypeNameAttribute()
    {
        return match ($this->reward_type) {
            'PROMO' => 'Promo',
            'DISCOUNT' => 'Discount',
            'CASHBACK' => 'Cashback',
            'FREEBIE' => 'Freebie',
            'OTHER' => 'Other',
            default => '-',
        };
    }

    public function getStatusNameAttribute()
    {
        return match ($this->reward_status) {
            'ACTIVE' => 'Aktif',
            'INACTIVE' => 'Tidak Aktif',
            default => '-',
        };
    }
}
