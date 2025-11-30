<?php
// app/Models/AssetModel.php - MODIFIED

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssetModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'manufacturer',
        'category',
        'is_requestable',
        'description',
        'depreciation_period',
    ];

    protected $casts = [
        'is_requestable' => 'boolean',
    ];

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class, 'model_id');
    }

    public function accessories(): HasMany
    {
        return $this->hasMany(Accessory::class, 'model_id');
    }

    /**
     * Accessor to get the total count of available assets and accessories for this model.
     */
    public function getAvailableCountAttribute(): int
    {
        $availableAssets = $this->assets()->where('status', 'Available')->whereNull('user_id')->count();
        $availableAccessories = $this->accessories()->where('status', 'Available')->whereNull('user_id')->count();
        return $availableAssets + $availableAccessories;
    }

    /**
     * Determine if this AssetModel represents an accessory type based on its category.
     * This centralizes the logic used in various controllers.
     *
     * @return bool
     */
    public function isAccessoryModel(): bool
    {
        $accessoryCategories = ['Peripheral', 'Accessory', 'Keyboard', 'Mouse', 'Other']; // Define accessory categories
        return in_array($this->category, $accessoryCategories);
    }
}