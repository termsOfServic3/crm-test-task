<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Manager;
use App\Models\Lead;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $manager1 = Manager::create(['name' => 'John Doe']);
        $manager2 = Manager::create(['name' => 'Jane Smith']);

        Lead::create([
            'name' => 'New Lead Without Manager',
            'phone' => '+380501234567',
        ]);

        Lead::create([
            'name' => 'Another New Lead',
            'phone' => '+380509876543',
        ]);

        Lead::create([
            'name' => 'Lead With Manager',
            'phone' => '+380501111111',
            'manager_id' => $manager1->id,
            'status' => 'in_progress',
        ]);

        Lead::create([
            'name' => 'Manager2 Lead',
            'phone' => '+380502222222',
            'manager_id' => $manager2->id,
        ]);
    }
}
