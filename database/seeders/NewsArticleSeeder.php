<?php

namespace Database\Seeders;

use App\Models\NewsArticle;
use Illuminate\Database\Seeder;

class NewsArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'The Rise of Plant-Based Cooking',
                'summary' => 'Discover how plant-based cooking is revolutionizing the culinary world and learn simple techniques to incorporate more vegetables into your meals.',
                'content' => 'Plant-based cooking has taken the culinary world by storm, offering delicious alternatives to traditional meat-based dishes. From jackfruit pulled pork to cashew-based cheeses, chefs are finding innovative ways to create satisfying meals without animal products.',
                'read_time' => '5 min read',
                'category' => 'Trends',
                'is_published' => true,
            ],
            [
                'title' => 'Sustainable Kitchen Practices',
                'summary' => 'Learn how to reduce food waste and make your kitchen more environmentally friendly with these simple tips and techniques.',
                'content' => 'Creating a sustainable kitchen doesn\'t have to be complicated. Simple changes like composting food scraps, using reusable containers, and planning meals can significantly reduce your environmental impact while saving money.',
                'read_time' => '7 min read',
                'category' => 'Sustainability',
                'is_published' => true,
            ],
            [
                'title' => 'Fermentation: The Ancient Art of Preservation',
                'summary' => 'Explore the world of fermentation and learn how to make your own kimchi, sauerkraut, and kombucha at home.',
                'content' => 'Fermentation is one of the oldest food preservation methods, dating back thousands of years. Not only does it extend the shelf life of foods, but it also enhances their nutritional value and creates unique flavors.',
                'read_time' => '8 min read',
                'category' => 'Techniques',
                'is_published' => true,
            ],
            [
                'title' => 'Seasonal Cooking: Embracing Local Ingredients',
                'summary' => 'Discover the benefits of cooking with seasonal ingredients and learn how to create menus that celebrate the best of each season.',
                'content' => 'Cooking with seasonal ingredients not only supports local farmers but also ensures you\'re getting the freshest, most flavorful produce. Each season brings its own unique ingredients and cooking opportunities.',
                'read_time' => '6 min read',
                'category' => 'Local Food',
                'is_published' => true,
            ],
            [
                'title' => 'The Science of Flavor Pairing',
                'summary' => 'Understand the chemistry behind why certain flavors work well together and learn to create harmonious flavor combinations.',
                'content' => 'Flavor pairing isn\'t just about taste—it\'s about understanding the molecular compounds that create aromas and how they interact. This scientific approach can help you create more sophisticated and balanced dishes.',
                'read_time' => '9 min read',
                'category' => 'Science',
                'is_published' => true,
            ],
            [
                'title' => 'Kitchen Safety: Essential Tips for Home Cooks',
                'summary' => 'Stay safe in the kitchen with these essential safety tips covering knife skills, fire prevention, and food handling.',
                'content' => 'Kitchen safety is paramount for any home cook. From proper knife handling to preventing cross-contamination, these essential tips will help you cook confidently and safely.',
                'read_time' => '4 min read',
                'category' => 'Safety',
                'is_published' => true,
            ],
        ];

        foreach ($articles as $articleData) {
            NewsArticle::create($articleData);
        }
    }
}
