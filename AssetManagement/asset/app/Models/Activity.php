<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action_type', // 'checkout', 'checkin'
        'itemable_id',
        'itemable_type',
        'target_user_id',
        'notes',
        'created_at', // Allow setting date manually for seeders
    ];

    // The Admin/System performing the action
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // The User receiving the item
    public function targetUser()
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    // Polymorphic relation (Works for both Asset and Accessory)
    public function itemable()
    {
        return $this->morphTo();
    }
}