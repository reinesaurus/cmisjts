<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RewardChangeRequest extends Model
{
    protected $table = 'reward_change_requests';

    protected $primaryKey = 'id';

    protected $fillable = [
        'reward_id',
        'requested_by',
        'decided_by',
        'reward_name',
        'reward_type',
        'reward_status',
        'description',
        'image_path',
        'point_costs',
        'redeem_amount_limit',
        'per_customer_redeem_limit',
        'membership_tier_ids',
        'redeem_start_at',
        'redeem_end_at',
        'requested_at',
        'decided_at',
        'change_type',
        'status',
    ];

    protected $casts = [
        'point_costs' => 'integer',
        'redeem_amount_limit' => 'integer',
        'per_customer_redeem_limit' => 'integer',
        'membership_tier_ids' => 'array',
        'redeem_start_at' => 'datetime',
        'redeem_end_at' => 'datetime',
        'requested_at' => 'datetime',
        'decided_at' => 'datetime',
    ];

    public function reward()
    {
        return $this->belongsTo(Reward::class, 'reward_id', 'id');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by', 'id');
    }

    public function decider()
    {
        return $this->belongsTo(User::class, 'decided_by', 'id');
    }

    public function getChangeTypeNameAttribute()
    {
        return match ($this->change_type) {
            'CREATE' => 'Tambah',
            'UPDATE' => 'Ubah',
            'ARCHIVE' => 'Arsip',
            default => '-',
        };
    }

    public function getStatusNameAttribute()
    {
        return match ($this->status) {
            'PENDING' => 'Menunggu Validasi',
            'APPROVED' => 'Disetujui',
            'REJECTED' => 'Ditolak',
            default => '-',
        };
    }
}
