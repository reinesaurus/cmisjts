<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipTier extends Model
{
    protected $table = 'membership_tiers';

    protected $primaryKey = 'id';

    protected $fillable = [
        'tier_name',
        'tier_rank',
        'minimum_annual_purchase',
    ];

    protected $casts = [
        'tier_rank' => 'integer',
        'minimum_annual_purchase' => 'integer',
    ];

    public function customers()
    {
        return $this->hasMany(Customer::class, 'membership_tier_id', 'id');
    }

    public function rewardEligibleTiers()
    {
        return $this->hasMany(RewardEligibleTier::class, 'membership_tier_id', 'id');
    }

    public function rewards()
    {
        return $this->belongsToMany(
            Reward::class,
            'reward_eligible_tiers',
            'membership_tier_id',
            'reward_id'
        )->withTimestamps();
    }
}
