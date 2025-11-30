<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\AssignedItemsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\RequestController;
use App\Http\Controllers\User\AccessoryRequestController; // Ensure this is imported correctly
use App\Http\Controllers\User\UserHistoryController;
use App\Http\Controllers\User\UserProfileController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\AssetModelController;
use App\Http\Controllers\Admin\AccessoryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\RequestController as AdminRequestController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'can:access-admin-area'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Asset Management
        Route::resource('/assets', AssetController::class);
        Route::resource('/asset-models', AssetModelController::class);
        Route::resource('/users', AdminUserController::class);
        Route::resource('/accessories', AccessoryController::class);

        // User Requests Management
        Route::get('/requests', [AdminRequestController::class, 'index'])->name('requests.index');
        Route::get('/requests/{request}', [AdminRequestController::class, 'show'])->name('requests.show');
        Route::get('/requests/{request}/approve', [AdminRequestController::class, 'approveForm'])->name('requests.approve-form');
        Route::post('/requests/{request}/approve', [AdminRequestController::class, 'approve'])->name('requests.approve');
        Route::get('/requests/{request}/reject', [AdminRequestController::class, 'rejectForm'])->name('requests.reject-form');
        Route::post('/requests/{request}/reject', [AdminRequestController::class, 'reject'])->name('requests.reject');

        // Import (placeholder)
        Route::get('/import', function () {
            return view('admin.import-placeholder');
        })->name('import.show');

        // Checkout & Checkin Routes for Assets
        Route::post('/assets/{asset}/checkout', [AssetController::class, 'checkout'])->name('assets.checkout');
        Route::put('/assets/{asset}/checkin', [AssetController::class, 'checkin'])->name('assets.checkin');
        Route::get('/assets/{asset}/checkout-form', [AssetController::class, 'showCheckoutForm'])->name('assets.checkout-form');
        Route::get('/assets/{asset}/checkin-form', [AssetController::class, 'showCheckinForm'])->name('assets.checkin-form');

        // Checkout & Checkin Routes for Accessories
        Route::post('/accessories/{accessory}/checkout', [AccessoryController::class, 'checkout'])->name('accessories.checkout');
        Route::put('/accessories/{accessory}/checkin', [AccessoryController::class, 'checkin'])->name('accessories.checkin');
        Route::get('/accessories/{accessory}/checkout-form', [AccessoryController::class, 'showCheckoutForm'])->name('accessories.checkout-form');
        Route::get('/accessories/{accessory}/checkin-form', [AccessoryController::class, 'showCheckinForm'])->name('accessories.checkin-form');
    });

/*
|--------------------------------------------------------------------------
| USER ROUTES (Authenticated users)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // User Dashboard
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // User Profile Management (custom pages via UserProfileController)
    Route::prefix('user/profile')->name('user.profile.')->group(function () {
        Route::get('/edit', [UserProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [UserProfileController::class, 'update'])->name('update');
        Route::put('/password', [UserProfileController::class, 'updatePassword'])->name('password.update');
        Route::put('/notification-preferences', [UserProfileController::class, 'updateNotificationPreferences'])->name('notification-preferences.update');
        
        // Profile Picture Routes
        Route::put('/picture', [UserProfileController::class, 'updateProfilePicture'])->name('picture.update');
        Route::delete('/picture', [UserProfileController::class, 'deleteProfilePicture'])->name('picture.delete');
    });

    // Jetstream's default profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // User Request Flow
    Route::prefix('user/requests')->name('user.requests.')->group(function () {

        // 1. Browse Specific Assets (for 'Specific' requests)
        Route::get('/asset/browse', [RequestController::class, 'browseAssetsForRequest'])->name('browse_assets');

        // 2. Create General Asset Request Form (for 'General' requests of Asset Models)
        Route::get('/asset/general', [RequestController::class, 'createGeneralRequestForm'])->name('create_general');

        // 3. Submit General Asset Request
        Route::post('/asset/new', [RequestController::class, 'storeGeneral'])->name('store_general');

        // 4. Submit Specific Tagged Asset Request (from the modal on browse_assets page)
        Route::post('/asset/specific', [RequestController::class, 'storeSpecific'])->name('store_specific');

        // 5. General Accessory Request Flow (request by model type)
        Route::get('/accessory/general', [AccessoryRequestController::class, 'create'])->name('accessory_create_general'); // Renamed for clarity
        Route::post('/accessory/general', [AccessoryRequestController::class, 'store'])->name('accessory_store_general'); // Renamed for clarity

        // NEW: 6. Browse Specific Accessories (for 'Specific' requests)
        Route::get('/accessory/browse', [RequestController::class, 'browseAccessoriesForRequest'])->name('browse_accessories');

        // NEW: 7. Submit Specific Accessory Request (from the modal on browse_accessories page)
        Route::post('/accessory/specific', [AccessoryRequestController::class, 'storeSpecificAccessory'])->name('store_specific_accessory');


        // 8. General list of user's requests (My Requests history)
        Route::get('/', [RequestController::class, 'index'])->name('index');
        Route::delete('/{requestToCancel}/cancel', [RequestController::class, 'cancel'])->name('cancel');
    });

    // Assigned Items & History
    Route::get('/user/assigned-items', [AssignedItemsController::class, 'index'])->name('user.assigned_items');
    Route::prefix('user/history')->name('user.history.')->group(function () {
        Route::get('/', [UserHistoryController::class, 'index'])->name('index');
    });
});

// Route for Jetstream API Tokens
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user/api-tokens', function () {
        return view('api.index');
    })->name('api-tokens.index');
});

// Standard authentication routes (Fortify/Jetstream)
require __DIR__ . '/auth.php';