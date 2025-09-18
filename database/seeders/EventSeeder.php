<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            [
                'title' => 'Italian Cooking Masterclass',
                'description' => 'Learn the secrets of authentic Italian cuisine from our master chef. We\'ll cover pasta making, sauce techniques, and traditional recipes.',
                'event_date' => now()->addDays(7)->setTime(18, 0),
                'time' => '6:00 PM EST',
                'location' => 'FoodFusion Kitchen Studio',
                'max_participants' => 20,
                'current_participants' => 12,
                'is_active' => true,
            ],
            [
                'title' => 'Thai Street Food Workshop',
                'description' => 'Discover the vibrant flavors of Thai street food. Learn to make pad thai, tom yum soup, and mango sticky rice.',
                'event_date' => now()->addDays(14)->setTime(19, 0),
                'time' => '7:00 PM EST',
                'location' => 'Community Center',
                'max_participants' => 15,
                'current_participants' => 8,
                'is_active' => true,
            ],
            [
                'title' => 'Baking Fundamentals',
                'description' => 'Perfect your baking skills with this comprehensive workshop covering bread, pastries, and desserts.',
                'event_date' => now()->addDays(21)->setTime(10, 0),
                'time' => '10:00 AM EST',
                'location' => 'Artisan Bakery',
                'max_participants' => 12,
                'current_participants' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Farm-to-Table Cooking',
                'description' => 'Learn sustainable cooking practices using fresh, local ingredients from our partner farms.',
                'event_date' => now()->addDays(28)->setTime(16, 0),
                'time' => '4:00 PM EST',
                'location' => 'Green Valley Farm',
                'max_participants' => 25,
                'current_participants' => 18,
                'is_active' => true,
            ],
            [
                'title' => 'Wine Pairing Workshop',
                'description' => 'Discover the art of pairing wine with food. Learn about different wine regions and flavor profiles.',
                'event_date' => now()->addDays(35)->setTime(18, 30),
                'time' => '6:30 PM EST',
                'location' => 'Vineyard Tasting Room',
                'max_participants' => 18,
                'current_participants' => 14,
                'is_active' => true,
            ],
        ];

        foreach ($events as $eventData) {
            Event::create($eventData);
        }
    }
}
