<?php
// database/seeders/AdminUserSeeder.php - FINAL UPDATED for Admin User Management

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage; // ADDED: For creating profile photo directory

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ADDED: Create profile-photos directory if it doesn't exist, to prevent errors if running `db:seed` directly
        if (!Storage::disk('public')->exists('profile-photos')) {
            Storage::disk('public')->makeDirectory('profile-photos');
        }

        User::updateOrCreate(
            ['email' => 'admin.jnec@rub.edu.bt'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true, // ADDED
                'receives_email_notifications' => true, // Assuming this field exists
                'phone_number' => '+97517123456', // ADDED
                'department' => 'IT Department', // ADDED
                'profile_photo_path' => 'profile-photos/admin.jpg', // ADDED: Example path (ensure file exists in public/profile-photos)
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Regular User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_active' => true, // ADDED
                'receives_email_notifications' => true,
                'phone_number' => '+97517654321', // ADDED
                'department' => 'HR Department', // ADDED
                'profile_photo_path' => 'profile-photos/user.jpg', // ADDED: Example path (ensure file exists in public/profile-photos)
            ]
        );

        // Add an inactive user for testing
        User::updateOrCreate(
            ['email' => 'inactive@example.com'],
            [
                'name' => 'Inactive User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_active' => false, // ADDED
                'receives_email_notifications' => false,
                'phone_number' => '+97517000000',
                'department' => 'Finance Department',
                'profile_photo_path' => null, // No photo for inactive user example
            ]
        );

        $this->command->info('Admin user (admin.jnec@rub.edu.bt) successfully created/set to role: admin with password: password');
        $this->command->info('Regular user (user@example.com) successfully created/set to role: user with password: password');
        $this->command->info('Inactive user (inactive@example.com) successfully created/set to role: user with password: password');
    }
}