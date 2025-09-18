import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import AppLayout from '@/layout/AppLayout';
import { Head } from '@inertiajs/react';
import { ArrowLeft, Bookmark, ChefHat, Clock, Eye, Flame, Heart, Leaf, Milk, Nut, Share2, Star, Users, Utensils, Wheat } from 'lucide-react';
import { useState } from 'react';

interface RecipeDetailProps {
    recipe: {
        id: string;
        title: string;
        description: string;
        time: string;
        difficulty: string;
        rating: number;
        reviews_count: number;
        image: string;
        category: string;
        ingredients: string[];
        instructions: string[];
        user: {
            first_name: string;
            last_name: string;
        } | null;
        nutrition_info?: {
            calories: number;
            protein: number;
            carbs: number;
            fat: number;
            fiber: number;
        };
        tags?: string[];
        servings: number;
        prep_time?: string;
        cook_time?: string;
        total_time?: string;
        calories_per_serving?: number;
        is_vegetarian: boolean;
        is_vegan: boolean;
        is_gluten_free: boolean;
        is_dairy_free: boolean;
        is_nut_free: boolean;
        views_count: number;
        likes_count: number;
        saves_count: number;
    };
}

export default function RecipeDetail({ recipe }: RecipeDetailProps) {
    const [activeTab, setActiveTab] = useState<'ingredients' | 'instructions' | 'nutrition'>('ingredients');
    const [isLiked, setIsLiked] = useState(false);
    const [isSaved, setIsSaved] = useState(false);

    const handleLike = () => {
        setIsLiked(!isLiked);
        // Here you would make an API call to update likes
    };

    const handleSave = () => {
        setIsSaved(!isSaved);
        // Here you would make an API call to save/unsave recipe
    };

    const handleShare = () => {
        if (navigator.share) {
            navigator.share({
                title: recipe.title,
                text: recipe.description,
                url: window.location.href,
            });
        } else {
            navigator.clipboard.writeText(window.location.href);
            // Show toast notification
        }
    };

    const getDietaryBadges = () => {
        const badges = [];
        if (recipe.is_vegetarian) badges.push({ label: 'Vegetarian', icon: Leaf, color: 'bg-green-100 text-green-800' });
        if (recipe.is_vegan) badges.push({ label: 'Vegan', icon: Leaf, color: 'bg-green-100 text-green-800' });
        if (recipe.is_gluten_free) badges.push({ label: 'Gluten Free', icon: Wheat, color: 'bg-yellow-100 text-yellow-800' });
        if (recipe.is_dairy_free) badges.push({ label: 'Dairy Free', icon: Milk, color: 'bg-blue-100 text-blue-800' });
        if (recipe.is_nut_free) badges.push({ label: 'Nut Free', icon: Nut, color: 'bg-orange-100 text-orange-800' });
        return badges;
    };

    return (
        <AppLayout title={`${recipe.title} - FoodFusion`}>
            <Head title={`${recipe.title} - FoodFusion`} />

            <div className="page-transition min-h-screen bg-background">
                <div className="container py-8">
                    {/* Back Button */}
                    <Button variant="outline" className="hover-lift mb-6" onClick={() => window.history.back()}>
                        <ArrowLeft className="mr-2 h-4 w-4" />
                        Back to Recipes
                    </Button>

                    <div className="grid grid-cols-1 gap-8 lg:grid-cols-3">
                        {/* Main Content */}
                        <div className="space-y-6 lg:col-span-2">
                            {/* Recipe Header */}
                            <Card className="animate-fade-in overflow-hidden">
                                <div className="relative h-80 md:h-96">
                                    <img src={recipe.image} alt={recipe.title} className="h-full w-full object-cover" />
                                    <div className="from-black/60 to-transparent absolute inset-0 bg-gradient-to-t" />
                                    <div className="absolute bottom-4 left-4 right-4 text-white">
                                        <Badge className="mb-2 bg-primary/90">{recipe.category}</Badge>
                                        <h1 className="mb-2 text-3xl font-bold">{recipe.title}</h1>
                                        <p className="text-lg text-white/90">{recipe.description}</p>
                                    </div>
                                </div>
                            </Card>

                            {/* Recipe Stats */}
                            <Card className="animate-slide-up p-6">
                                <div className="grid grid-cols-2 gap-4 md:grid-cols-4">
                                    <div className="text-center">
                                        <div className="mb-2 flex items-center justify-center">
                                            <Clock className="mr-1 h-5 w-5 text-primary" />
                                            <span className="font-semibold">{recipe.time}</span>
                                        </div>
                                        <p className="text-sm text-muted-foreground">Total Time</p>
                                    </div>
                                    <div className="text-center">
                                        <div className="mb-2 flex items-center justify-center">
                                            <Users className="mr-1 h-5 w-5 text-primary" />
                                            <span className="font-semibold">{recipe.servings}</span>
                                        </div>
                                        <p className="text-sm text-muted-foreground">Servings</p>
                                    </div>
                                    <div className="text-center">
                                        <div className="mb-2 flex items-center justify-center">
                                            <Star className="text-yellow-500 mr-1 h-5 w-5" />
                                            <span className="font-semibold">{recipe.rating}</span>
                                        </div>
                                        <p className="text-sm text-muted-foreground">{recipe.reviews_count} reviews</p>
                                    </div>
                                    <div className="text-center">
                                        <div className="mb-2 flex items-center justify-center">
                                            <Eye className="mr-1 h-5 w-5 text-primary" />
                                            <span className="font-semibold">{recipe.views_count}</span>
                                        </div>
                                        <p className="text-sm text-muted-foreground">Views</p>
                                    </div>
                                </div>
                            </Card>

                            {/* Dietary Information */}
                            {getDietaryBadges().length > 0 && (
                                <Card className="animate-slide-up p-6">
                                    <h3 className="mb-4 text-lg font-semibold">Dietary Information</h3>
                                    <div className="flex flex-wrap gap-2">
                                        {getDietaryBadges().map((badge, index) => (
                                            <Badge key={index} className={badge.color}>
                                                <badge.icon className="mr-1 h-3 w-3" />
                                                {badge.label}
                                            </Badge>
                                        ))}
                                    </div>
                                </Card>
                            )}

                            {/* Tags */}
                            {recipe.tags && recipe.tags.length > 0 && (
                                <Card className="animate-slide-up p-6">
                                    <h3 className="mb-4 text-lg font-semibold">Tags</h3>
                                    <div className="flex flex-wrap gap-2">
                                        {recipe.tags.map((tag, index) => (
                                            <Badge key={index} variant="secondary">
                                                #{tag}
                                            </Badge>
                                        ))}
                                    </div>
                                </Card>
                            )}

                            {/* Tab Navigation */}
                            <Card className="animate-scale-in">
                                <div className="border-b">
                                    <nav className="flex space-x-8 px-6">
                                        <button
                                            onClick={() => setActiveTab('ingredients')}
                                            className={`border-b-2 px-1 py-4 text-sm font-medium transition-colors ${
                                                activeTab === 'ingredients'
                                                    ? 'border-primary text-primary'
                                                    : 'border-transparent text-muted-foreground hover:text-foreground'
                                            }`}
                                        >
                                            <Utensils className="mr-2 inline h-4 w-4" />
                                            Ingredients
                                        </button>
                                        <button
                                            onClick={() => setActiveTab('instructions')}
                                            className={`border-b-2 px-1 py-4 text-sm font-medium transition-colors ${
                                                activeTab === 'instructions'
                                                    ? 'border-primary text-primary'
                                                    : 'border-transparent text-muted-foreground hover:text-foreground'
                                            }`}
                                        >
                                            <ChefHat className="mr-2 inline h-4 w-4" />
                                            Instructions
                                        </button>
                                        <button
                                            onClick={() => setActiveTab('nutrition')}
                                            className={`border-b-2 px-1 py-4 text-sm font-medium transition-colors ${
                                                activeTab === 'nutrition'
                                                    ? 'border-primary text-primary'
                                                    : 'border-transparent text-muted-foreground hover:text-foreground'
                                            }`}
                                        >
                                            <Flame className="mr-2 inline h-4 w-4" />
                                            Nutrition
                                        </button>
                                    </nav>
                                </div>

                                <div className="p-6">
                                    {activeTab === 'ingredients' && (
                                        <div className="animate-fade-in space-y-4">
                                            <h3 className="text-lg font-semibold">Ingredients</h3>
                                            <ul className="space-y-2">
                                                {recipe.ingredients.map((ingredient, index) => (
                                                    <li key={index} className="flex items-start">
                                                        <span className="mr-3 mt-1 h-2 w-2 flex-shrink-0 rounded-full bg-primary" />
                                                        <span>{ingredient}</span>
                                                    </li>
                                                ))}
                                            </ul>
                                        </div>
                                    )}

                                    {activeTab === 'instructions' && (
                                        <div className="animate-fade-in space-y-4">
                                            <h3 className="text-lg font-semibold">Instructions</h3>
                                            <ol className="space-y-4">
                                                {recipe.instructions.map((instruction, index) => (
                                                    <li key={index} className="flex">
                                                        <span className="mr-4 mt-1 flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-primary text-sm font-semibold text-white">
                                                            {index + 1}
                                                        </span>
                                                        <span>{instruction}</span>
                                                    </li>
                                                ))}
                                            </ol>
                                        </div>
                                    )}

                                    {activeTab === 'nutrition' && (
                                        <div className="animate-fade-in space-y-4">
                                            <h3 className="text-lg font-semibold">Nutrition Information</h3>
                                            {recipe.nutrition_info ? (
                                                <div className="grid grid-cols-2 gap-4 md:grid-cols-4">
                                                    <div className="rounded-lg bg-muted/50 p-4 text-center">
                                                        <div className="text-2xl font-bold text-primary">{recipe.nutrition_info.calories}</div>
                                                        <div className="text-sm text-muted-foreground">Calories</div>
                                                    </div>
                                                    <div className="rounded-lg bg-muted/50 p-4 text-center">
                                                        <div className="text-2xl font-bold text-primary">{recipe.nutrition_info.protein}g</div>
                                                        <div className="text-sm text-muted-foreground">Protein</div>
                                                    </div>
                                                    <div className="rounded-lg bg-muted/50 p-4 text-center">
                                                        <div className="text-2xl font-bold text-primary">{recipe.nutrition_info.carbs}g</div>
                                                        <div className="text-sm text-muted-foreground">Carbs</div>
                                                    </div>
                                                    <div className="rounded-lg bg-muted/50 p-4 text-center">
                                                        <div className="text-2xl font-bold text-primary">{recipe.nutrition_info.fat}g</div>
                                                        <div className="text-sm text-muted-foreground">Fat</div>
                                                    </div>
                                                </div>
                                            ) : (
                                                <p className="text-muted-foreground">Nutrition information not available for this recipe.</p>
                                            )}
                                        </div>
                                    )}
                                </div>
                            </Card>
                        </div>

                        {/* Sidebar */}
                        <div className="space-y-6">
                            {/* Author Info */}
                            <Card className="animate-slide-in-right p-6">
                                <h3 className="mb-4 text-lg font-semibold">Recipe Author</h3>
                                <div className="flex items-center space-x-3">
                                    <div className="flex h-12 w-12 items-center justify-center rounded-full bg-primary/10">
                                        <ChefHat className="h-6 w-6 text-primary" />
                                    </div>
                                    <div>
                                        <p className="font-semibold">
                                            {recipe.user ? `${recipe.user.first_name} ${recipe.user.last_name}` : 'Anonymous'}
                                        </p>
                                        <p className="text-sm text-muted-foreground">Recipe Creator</p>
                                    </div>
                                </div>
                            </Card>

                            {/* Action Buttons */}
                            <Card className="animate-slide-in-right p-6">
                                <h3 className="mb-4 text-lg font-semibold">Actions</h3>
                                <div className="space-y-3">
                                    <Button
                                        className="hover-lift w-full justify-start"
                                        variant={isLiked ? 'default' : 'outline'}
                                        onClick={handleLike}
                                    >
                                        <Heart className={`mr-2 h-4 w-4 ${isLiked ? 'fill-current' : ''}`} />
                                        {isLiked ? 'Liked' : 'Like'} ({recipe.likes_count})
                                    </Button>
                                    <Button
                                        className="hover-lift w-full justify-start"
                                        variant={isSaved ? 'default' : 'outline'}
                                        onClick={handleSave}
                                    >
                                        <Bookmark className={`mr-2 h-4 w-4 ${isSaved ? 'fill-current' : ''}`} />
                                        {isSaved ? 'Saved' : 'Save'} ({recipe.saves_count})
                                    </Button>
                                    <Button className="hover-lift w-full justify-start" variant="outline" onClick={handleShare}>
                                        <Share2 className="mr-2 h-4 w-4" />
                                        Share Recipe
                                    </Button>
                                </div>
                            </Card>

                            {/* Quick Stats */}
                            <Card className="animate-slide-in-right p-6">
                                <h3 className="mb-4 text-lg font-semibold">Quick Stats</h3>
                                <div className="space-y-3">
                                    <div className="flex justify-between">
                                        <span className="text-muted-foreground">Difficulty</span>
                                        <Badge variant="secondary">{recipe.difficulty}</Badge>
                                    </div>
                                    <div className="flex justify-between">
                                        <span className="text-muted-foreground">Category</span>
                                        <Badge>{recipe.category}</Badge>
                                    </div>
                                    {recipe.calories_per_serving && (
                                        <div className="flex justify-between">
                                            <span className="text-muted-foreground">Calories/Serving</span>
                                            <span className="font-semibold">{recipe.calories_per_serving}</span>
                                        </div>
                                    )}
                                </div>
                            </Card>
                        </div>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
