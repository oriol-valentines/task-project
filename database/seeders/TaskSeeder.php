<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::factory(10)->create(); //Crear 10 usuaris

        $users->each(function ($user) { 
            Task::factory(rand(1, 5))->create([ //crear entre 1 a 5 tasques per usuari
                'user_id' => $user->id 
            ]);
        });
    }
}
