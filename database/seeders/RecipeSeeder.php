<?php

namespace Database\Seeders;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a sample user if none exists
        $user = User::firstOrCreate(
            ['email' => 'chef@foodfusion.com'],
            [
                'first_name' => 'Chef',
                'last_name' => 'Master',
                'password' => bcrypt('password'),
            ]
        );

        $recipes = [
            [
                'title' => 'Classic Spaghetti Carbonara',
                'description' => 'A traditional Italian pasta dish with eggs, cheese, pancetta, and black pepper.',
                'time' => '25 mins',
                'difficulty' => 'Intermediate',
                'rating' => 4.8,
                'reviews_count' => 156,
                'category' => 'Italian',
                'ingredients' => [
                    '400g spaghetti',
                    '200g pancetta',
                    '4 large eggs',
                    '100g Pecorino Romano cheese',
                    'Black pepper',
                    'Salt'
                ],
                'instructions' => [
                    'Cook spaghetti according to package directions',
                    'Fry pancetta until crispy',
                    'Beat eggs with cheese and pepper',
                    'Combine hot pasta with pancetta',
                    'Add egg mixture and toss quickly'
                ],
                'user_id' => $user->id,
                'is_featured' => true,
                'is_published' => true,
                'image' => '/images/recipe-placeholder.svg',
                'nutrition_info' => [
                    'calories' => 520,
                    'protein' => 28,
                    'carbs' => 45,
                    'fat' => 24,
                    'fiber' => 2
                ],
                'tags' => ['pasta', 'italian', 'comfort-food', 'quick-meal'],
                'servings' => 4,
                'prep_time' => '10 mins',
                'cook_time' => '15 mins',
                'total_time' => '25 mins',
                'calories_per_serving' => 520,
                'is_vegetarian' => false,
                'is_vegan' => false,
                'is_gluten_free' => false,
                'is_dairy_free' => false,
                'is_nut_free' => true,
                'views_count' => 1250,
                'likes_count' => 89,
                'saves_count' => 156,
            ],
            [
                'title' => 'Thai Green Curry',
                'description' => 'Aromatic Thai curry with coconut milk, green curry paste, and fresh vegetables.',
                'time' => '35 mins',
                'difficulty' => 'Intermediate',
                'rating' => 4.6,
                'reviews_count' => 89,
                'category' => 'Thai',
                'ingredients' => [
                    '400ml coconut milk',
                    '2 tbsp green curry paste',
                    '300g chicken breast',
                    '1 bell pepper',
                    '1 eggplant',
                    'Thai basil leaves',
                    'Fish sauce',
                    'Brown sugar'
                ],
                'instructions' => [
                    'Heat half the coconut milk in a pan',
                    'Add curry paste and cook until fragrant',
                    'Add chicken and cook until done',
                    'Add vegetables and remaining coconut milk',
                    'Season with fish sauce and sugar',
                    'Garnish with basil leaves'
                ],
                'user_id' => $user->id,
                'is_featured' => true,
                'is_published' => true,
                'image' => '/images/chicken-curry.jpg',
            ],
            [
                'title' => 'Chocolate Chip Cookies',
                'description' => 'Soft and chewy chocolate chip cookies that are perfect for any occasion.',
                'time' => '45 mins',
                'difficulty' => 'Beginner',
                'rating' => 4.9,
                'reviews_count' => 234,
                'category' => 'Dessert',
                'ingredients' => [
                    '225g butter',
                    '150g brown sugar',
                    '100g white sugar',
                    '2 large eggs',
                    '2 tsp vanilla extract',
                    '280g all-purpose flour',
                    '1 tsp baking soda',
                    '1 tsp salt',
                    '300g chocolate chips'
                ],
                'instructions' => [
                    'Preheat oven to 375°F (190°C)',
                    'Cream butter and sugars together',
                    'Beat in eggs and vanilla',
                    'Mix in flour, baking soda, and salt',
                    'Fold in chocolate chips',
                    'Drop rounded tablespoons onto baking sheet',
                    'Bake for 9-11 minutes'
                ],
                'user_id' => $user->id,
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'title' => 'Grilled Salmon with Herbs',
                'description' => 'Perfectly grilled salmon fillet with fresh herbs and lemon.',
                'time' => '20 mins',
                'difficulty' => 'Beginner',
                'rating' => 4.7,
                'reviews_count' => 67,
                'category' => 'Seafood',
                'ingredients' => [
                    '4 salmon fillets',
                    '2 tbsp olive oil',
                    'Fresh dill',
                    'Fresh parsley',
                    'Lemon',
                    'Salt and pepper',
                    'Garlic powder'
                ],
                'instructions' => [
                    'Preheat grill to medium-high',
                    'Season salmon with salt, pepper, and garlic powder',
                    'Brush with olive oil',
                    'Grill for 4-5 minutes per side',
                    'Garnish with fresh herbs and lemon'
                ],
                'user_id' => $user->id,
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'title' => 'Beef Stir Fry',
                'description' => 'Quick and easy beef stir fry with vegetables and savory sauce.',
                'time' => '30 mins',
                'difficulty' => 'Beginner',
                'rating' => 4.5,
                'reviews_count' => 123,
                'category' => 'Asian',
                'ingredients' => [
                    '500g beef sirloin',
                    '2 bell peppers',
                    '1 onion',
                    '2 cloves garlic',
                    'Soy sauce',
                    'Oyster sauce',
                    'Sesame oil',
                    'Cornstarch'
                ],
                'instructions' => [
                    'Slice beef thinly against the grain',
                    'Marinate beef with soy sauce and cornstarch',
                    'Heat oil in wok or large pan',
                    'Stir fry beef until browned',
                    'Add vegetables and cook until tender',
                    'Add sauce and toss everything together'
                ],
                'user_id' => $user->id,
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'title' => 'Mediterranean Quinoa Bowl',
                'description' => 'Healthy quinoa bowl with Mediterranean vegetables and feta cheese.',
                'time' => '25 mins',
                'difficulty' => 'Beginner',
                'rating' => 4.4,
                'reviews_count' => 78,
                'category' => 'Healthy',
                'ingredients' => [
                    '1 cup quinoa',
                    'Cherry tomatoes',
                    'Cucumber',
                    'Red onion',
                    'Kalamata olives',
                    'Feta cheese',
                    'Olive oil',
                    'Lemon juice',
                    'Fresh oregano'
                ],
                'instructions' => [
                    'Cook quinoa according to package directions',
                    'Chop all vegetables into bite-sized pieces',
                    'Mix quinoa with vegetables',
                    'Add olives and feta cheese',
                    'Dress with olive oil and lemon juice',
                    'Garnish with fresh oregano'
                ],
                'user_id' => $user->id,
                'is_featured' => false,
                'is_published' => true,
            ],
        ];

        foreach ($recipes as $recipeData) {
            Recipe::create($recipeData);
        }
    }
}
