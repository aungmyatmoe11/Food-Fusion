import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import AppLayout from '@/layout/AppLayout';
import { Head } from '@inertiajs/react';
import { ArrowRight, Clock, Star, Users } from 'lucide-react';

interface Recipe {
    id: number;
    title: string;
    description: string;
    time: string;
    difficulty: string;
    rating: number;
    reviews_count: number;
    image?: string;
    category: string;
    user?: {
        first_name: string;
        last_name: string;
    };
}

interface CommunityPageProps {
    communityRecipes: {
        data: Recipe[];
        links: any[];
        meta: any;
    };
}

export default function CommunityPage({ communityRecipes }: CommunityPageProps) {
    return (
        <AppLayout title="Community Cookbook - FoodFusion">
            <Head title="Community Cookbook - FoodFusion" />

            <div className="min-h-screen py-16">
                <div className="container">
                    <div className="mb-12 text-center">
                        <h1 className="mb-6 text-4xl font-bold md:text-5xl">Community Cookbook</h1>
                        <p className="mx-auto max-w-2xl text-xl leading-relaxed text-muted-foreground">
                            Discover recipes shared by our amazing community members. From family traditions to creative experiments, these are the
                            dishes that bring us together.
                        </p>
                    </div>

                    <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                        {communityRecipes.data.map((recipe) => (
                            <Card key={recipe.id} className="group cursor-pointer overflow-hidden transition-shadow hover:shadow-warm">
                                <div className="relative">
                                    <img
                                        src={recipe.image || '/api/placeholder/300/200'}
                                        alt={recipe.title}
                                        className="h-48 w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                    />
                                    <Badge className="absolute left-3 top-3 bg-primary/90">{recipe.category}</Badge>
                                    <div className="bg-black/70 absolute right-3 top-3 flex items-center rounded-md px-2 py-1 text-sm text-white">
                                        <Star className="fill-yellow-400 text-yellow-400 mr-1 h-3 w-3" />
                                        {recipe.rating}
                                    </div>
                                </div>
                                <div className="space-y-4 p-6">
                                    <h3 className="text-lg font-semibold transition-colors group-hover:text-primary">{recipe.title}</h3>
                                    <p className="text-sm leading-relaxed text-muted-foreground">{recipe.description}</p>
                                    <div className="flex items-center justify-between text-sm text-muted-foreground">
                                        <span className="flex items-center">
                                            <Clock className="mr-1 h-4 w-4" />
                                            {recipe.time}
                                        </span>
                                        <span>{recipe.difficulty}</span>
                                        <span>{recipe.reviews_count} reviews</span>
                                    </div>
                                    {recipe.user && (
                                        <div className="flex items-center space-x-2 text-sm text-muted-foreground">
                                            <Users className="h-4 w-4" />
                                            <span>
                                                By {recipe.user.first_name} {recipe.user.last_name}
                                            </span>
                                        </div>
                                    )}
                                </div>
                            </Card>
                        ))}
                    </div>

                    {communityRecipes.data.length === 0 && (
                        <div className="py-12 text-center">
                            <p className="text-lg text-muted-foreground">No community recipes yet. Be the first to share!</p>
                        </div>
                    )}

                    <div className="mt-12 text-center">
                        <Button size="lg" className="bg-gradient-hero hover:opacity-90">
                            Share Your Recipe
                            <ArrowRight className="ml-2 h-5 w-5" />
                        </Button>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
