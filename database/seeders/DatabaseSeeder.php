<?php

namespace Database\Seeders;

use App\Models\Developer;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $proyectoA = Project::create(['name'=>'Sistema FIDES']);
        $proyectoB = Project::create(['name'=>'Saas Template Store']);

        $dev1=Developer::create(['name'=>'Otto']);
        $dev2=Developer::create(['name'=>'Gabriela']);
        $dev3=Developer::create(['name'=>'Wilson']);

        $proyectoA->developers()->attach([$dev1->id, $dev2->id]);
    }
}
