<?php
// app/Models/Accessory.php - CONFIRMED (no changes from previous)
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Accessory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'tag',
        'serial',
        'model_id',
        'user_id',
        'status',
        'purchase_date',
        'purchase_cost',
        'notes',
        'checked_out_at',
        'expected_checkin_date',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'checked_out_at' => 'datetime',
        'expected_checkin_date' => 'date',
    ];

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function model(): BelongsTo
    {
        return $this->belongsTo(AssetModel::class, 'model_id');
    }
}