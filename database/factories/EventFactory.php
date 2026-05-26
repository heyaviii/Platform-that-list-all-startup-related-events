<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Event;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $locations = [
            'Bengaluru, Karnataka', 'Hyderabad, Telangana', 'Mumbai, Maharashtra', 
            'Pune, Maharashtra', 'Chennai, Tamil Nadu', 'New Delhi, Delhi',
            'Gurugram, Haryana', 'Noida, Uttar Pradesh', 'Ahmedabad, Gujarat',
            'Virtual / Online', 'Global (Online)', 'Kochi, Kerala'
        ];

        $organizers = [
            'Startup India', 'TechStars', 'Y Combinator Local', 'NASSCOM',
            'Sequoia Capital Surge', 'Accel Partners', 'Google for Startups',
            'AWS Startups', 'Microsoft Founders Hub', 'Local Angel Network'
        ];

        $categories = ['Hackathons', 'Startup Meetups', 'Funding Events', 'Workshops', 'Incubation Programs'];

        // Pick a random date within the next 3 months
        $eventDate = $this->faker->dateTimeBetween('now', '+3 months');
        // Deadline is randomly 1 to 14 days before the event
        $deadline = (clone $eventDate)->modify('-' . rand(1, 14) . ' days');

        return [
            'title' => $this->faker->catchPhrase() . ' ' . $this->faker->randomElement(['Summit', 'Hackathon', 'Meetup', 'Workshop', 'Mixer', 'Cohort']),
            'description' => $this->faker->paragraph(4),
            'category' => $this->faker->randomElement($categories),
            'organizer' => $this->faker->randomElement($organizers),
            'location' => $this->faker->randomElement($locations),
            'capacity' => $this->faker->numberBetween(20, 200),
            'date' => $eventDate,
            'deadline' => $deadline,
            // Fetch random tech/startup themed images from unsplash source
            'image' => 'https://images.unsplash.com/photo-' . $this->faker->randomElement([
                '1504384308090-c894fdcc538d', '1522071820081-009f0129c71c', '1559526324-4b87b5e36e44',
                '1531482615713-2afd69097998', '1515187029135-18ee286d815b', '1454165804606-c3d57bc86b40',
                '1540575467063-178a50c2df87', '1556761175-5973dc0f32e7', '1552664730-d307ca884978',
                '1517245386807-bb43f82c33c4', '1505373877841-8d25f7d46678', '1521737604893-d14cc237f11d'
            ]) . '?w=800&auto=format&fit=crop',
        ];
    }
}
