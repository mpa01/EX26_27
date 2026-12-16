<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Category;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            try{
                User::create([
                'first_name' => 'admin',
                'last_name' => 'admin',
                'password' => bcrypt('12345678'),
                'email' => 'admin@fotballib.com',
                'role_id' => Role::where('name', 'admin')->value('id'),
            ]);

            $jsonData = file_get_contents('C:\temp\ex2627\ex2627.json');
            $users = json_decode($jsonData, true);
            

            foreach ($users['usuaris']['usuari'] as $user){
                $newUser = User::create([
                    'first_name' => $user['first_name'],
                    'last_name' => $user['last_name'],
                    'email' => $user['email'],
                    'password' => bcrypt($user['password']),
                    'dni' => $user['dni'],
                    'role_id' => Role::where('name', 'visitant')->value('id'),
                ]);

                foreach ($user['incidents'] as $incident) {
                    $cat = Category::firstOrCreate(['name' => $incident['category']]);
                    $newUser->categories()->attach($cat->id, [
                        'description' => $incident['description'],
                        'status' => $incident['status'] ?? 'pending',
                        'priority' => $incident['priority'],
                    ]);
                }
            }

        } catch (\Exception $e) {
            // Handle the exception, e.g., log it or display an error message
            echo "Error: " . $e->getMessage();
        }
    }
}
