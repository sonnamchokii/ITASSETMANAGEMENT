<?php
// app/Models/Request.php - CORRECTED TYPO

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // Corrected this line if there was an issue in your editor
use Illuminate\Database\Eloquent\Relations\BelongsTo; // CORRECTED: Changed '->' to '\'

class Request extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'asset_model_id',
        'asset_id',         // The specific asset ID requested via modal (if 'Specific' type)
        'type',             // 'General' or 'Specific'
        'requested_item_description', // ADDED: New field for general asset description
        'requested_item_category_type', // ADDED: To distinguish free-text asset vs accessory
        'needed_by_date',
        'justification',
        'admin_notes',
        'status',
        'fulfilled_asset_id',   // Used for fulfilled Assets
        // 'assigned_asset_id', // This seems redundant if fulfilled_asset_id is used for assets.
                             // For consistency, I'll stick to 'fulfilled_asset_id' for Assets.
        'assigned_accessory_id',// For fulfilled Accessories - THIS IS THE KEY!
        'processed_at',
    ];

    protected $casts = [
        'needed_by_date' => 'date',
        'processed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assetModel(): BelongsTo
    {
        return $this->belongsTo(AssetModel::class);
    }

    // Relationship to the specific asset requested by the user (if type 'Specific')
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    // Relationship to the specific Asset *actually* assigned during fulfillment
    public function fulfilledAsset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'fulfilled_asset_id');
    }

    // NEW: Relationship to the specific Accessory *actually* assigned during fulfillment
    public function assignedAccessory(): BelongsTo
    {
        return $this->belongsTo(Accessory::class, 'assigned_accessory_id');
    }
}