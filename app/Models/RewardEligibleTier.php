<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RewardEligibleTier extends Model
{
    protected $table = 'reward_eligible_tiers';

    protected $primaryKey = 'id';

    protected $fillable = [
        'reward_id',
        'membership_tier_id',
    ];

    public function reward()
    {
        return $this->belongsTo(Reward::class, 'reward_id', 'id');
    }

    public function membershipTier()
    {
        return $this->belongsTo(MembershipTier::class, 'membership_tier_id', 'id');
    }
}