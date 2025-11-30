<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AssetModelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Optimized to count both assets and accessories efficiently
        // Changed orderBy('name') to latest() so newest models appear first
        $assetModels = AssetModel::withCount('assets', 'accessories')
                                ->latest() 
                                ->paginate(20);

        return view('admin.asset-models.index', compact('assetModels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ['Laptop', 'Monitor', 'Keyboard', 'Mouse', 'Tablet', 'Peripheral', 'Accessory', 'Other']; // Example categories
        return view('admin.asset-models.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:asset_models,name',
            'manufacturer' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'depreciation_period' => 'nullable|integer|min:0',
            'is_requestable' => 'boolean',
        ]);

        AssetModel::create($validated);

        return redirect()->route('admin.asset-models.index')
                         ->with('success', 'Asset Model created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AssetModel $assetModel)
    {
        $assetModel->load('assets', 'accessories'); // Eager load for display
        return view('admin.asset-models.show', compact('assetModel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AssetModel $assetModel)
    {
        $categories = ['Laptop', 'Monitor', 'Keyboard', 'Mouse', 'Tablet', 'Peripheral', 'Accessory', 'Other']; // Example categories
        return view('admin.asset-models.edit', compact('assetModel', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AssetModel $assetModel)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:asset_models,name,' . $assetModel->id,
            'manufacturer' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'depreciation_period' => 'nullable|integer|min:0',
            'is_requestable' => 'boolean',
        ]);

        $assetModel->update($validated);

        return redirect()->route('admin.asset-models.index')
                         ->with('success', 'Asset Model updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AssetModel $assetModel)
    {
        // Check if there are any assets or accessories linked to this model before deleting
        if ($assetModel->assets()->exists() || $assetModel->accessories()->exists()) {
            return redirect()->route('admin.asset-models.index')
                             ->with('error', 'Cannot delete Asset Model. Assets or Accessories are currently linked to it.');
        }

        $assetModel->delete();
        return redirect()->route('admin.asset-models.index')
                         ->with('success', 'Asset Model deleted successfully.');
    }
}