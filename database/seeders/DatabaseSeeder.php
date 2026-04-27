<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Thread;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'email' => 'test@correo.com',
            'name' => 'Test User',
            'password' => '12345678'
        ]);
        \App\Models\User::factory()->create(['email' => 'i@app.com']);
        \App\Models\User::factory(9)->create();

        \App\Models\Category::factory(10)->create();
        
        \App\Models\Thread::factory(20)->create();
    }
}
