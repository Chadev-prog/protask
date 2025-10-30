<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User; // modèle User
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'], // condition d’unicité
            [
                'name' => 'Super Admin',
                'email' => 'admin@protask.com',
                'password' => Hash::make('password123'), // change par ton mot de passe
                'role' => 'admin', // si tu as une colonne "role" dans users
            ]
        );
    }
}
