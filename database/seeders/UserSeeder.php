<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's users.
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@bibliotheque.test']);
        $admin->fill([
            'name' => 'Administrateur',
            'password' => 'password',
        ]);
        $admin->role = 'admin';
        $admin->save();

        $user = User::firstOrNew(['email' => 'user@bibliotheque.test']);
        $user->fill([
            'name' => 'Utilisateur',
            'password' => 'password',
        ]);
        $user->role = 'user';
        $user->save();
    }
}
