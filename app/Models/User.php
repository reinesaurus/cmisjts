<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function customer()
    {
        return $this->hasOne(Customer::class, 'user_id', 'id');
    }

    public function createdTransactions()
    {
        return $this->hasMany(Transaction::class, 'created_by', 'id');
    }

    public function handledTransactions()
    {
        return $this->hasMany(Transaction::class, 'handled_by', 'id');
    }

    public function rewards()
    {
        return $this->hasMany(Reward::class, 'created_by', 'id');
    }

    public function requestedRewardChanges()
    {
        return $this->hasMany(RewardChangeRequest::class, 'requested_by', 'id');
    }

    public function decidedRewardChanges()
    {
        return $this->hasMany(RewardChangeRequest::class, 'decided_by', 'id');
    }

    public function decidedRedemptions()
    {
        return $this->hasMany(Redemption::class, 'decided_by', 'id');
    }
}