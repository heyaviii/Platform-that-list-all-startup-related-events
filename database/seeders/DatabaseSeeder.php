<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Event;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin User
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@startupsphere.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin',
        ]);

        // 2. Seed Test Users (Student, Founder, Investor)
        User::create([
            'name' => 'Aditya Sharma',
            'email' => 'student@startupsphere.com',
            'password' => Hash::make('password123'),
            'role' => 'Student',
        ]);

        User::create([
            'name' => 'Vikram Seth',
            'email' => 'founder@startupsphere.com',
            'password' => Hash::make('password123'),
            'role' => 'Founder',
        ]);

        User::create([
            'name' => 'Rajesh Gupta',
            'email' => 'investor@startupsphere.com',
            'password' => Hash::make('password123'),
            'role' => 'Investor',
        ]);

        // 3. Seed Sample Startup Events using Factory
        // Hackathons (8 to 10)
        Event::factory()->count(9)->create(['category' => 'Hackathons']);
        // Workshops (5 to 7)
        Event::factory()->count(6)->create(['category' => 'Workshops']);
        // Funding Events (3 to 4)
        Event::factory()->count(4)->create(['category' => 'Funding Events']);
        // Startup Meets (7 to 10)
        Event::factory()->count(8)->create(['category' => 'Startup Meetups']);
        // Incubation Programs (4 to 5)
        Event::factory()->count(5)->create(['category' => 'Incubation Programs']);

        // Explicitly create 1 or 2 Global Hackathons as requested
        Event::factory()->create([
            'title' => 'Global AI Horizons Hackathon 2026',
            'category' => 'Hackathons',
            'location' => 'Global (Online)',
            'description' => 'A worldwide 72-hour virtual hackathon where participants build generative AI agents that solve massive real-world logistics problems.',
        ]);

        Event::factory()->create([
            'title' => 'Web3 Global Innovators Challenge',
            'category' => 'Hackathons',
            'location' => 'Global (Online)',
            'description' => 'A massive global decentralized hackathon focused on bringing the next billion users to the blockchain ecosystem. Prize pool of $100,000 in crypto.',
        ]);
    }
}
