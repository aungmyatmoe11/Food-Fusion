import React from 'react';
import { Link } from '@inertiajs/react';
import { Card } from './card';
import { Badge } from './badge';
import { Clock, Star, Eye, Heart, Bookmark } from 'lucide-react';

interface RecipeCardProps {
    recipe: {
        id: string | number;
        title: string;
        description: string;
        time: string;
        difficulty: string;
        rating: number;
        reviews_count: number;
        image?: string;
        category: string;
        views_count?: number;
        likes_count?: number;
        saves_count?: number;
        is_featured?: boolean;
        user?: {
            first_name: string;
            last_name: string;
        } | null;
    };
    variant?: 'default' | 'featured' | 'compact';
    showEngagement?: boolean;
    className?: string;
}

export const RecipeCard: React.FC<RecipeCardProps> = ({
    recipe,
    variant = 'default',
    showEngagement = false,
    className = '',
}) => {
    const getDifficultyColor = (difficulty: string) => {
        switch (difficulty.toLowerCase()) {
            case 'beginner':
                return 'bg-green-100 text-green-800 border-green-200';
            case 'intermediate':
                return 'bg-yellow-100 text-yellow-800 border-yellow-200';
            case 'advanced':
                return 'bg-red-100 text-red-800 border-red-200';
            default:
                return 'bg-gray-100 text-gray-800 border-gray-200';
        }
    };

    const getCardClasses = () => {
        const baseClasses = 'group cursor-pointer overflow-hidden transition-all duration-300';
        
        switch (variant) {
            case 'featured':
                return `${baseClasses} hover-lift hover-glow border-2 border-primary/20`;
            case 'compact':
                return `${baseClasses} hover-scale`;
            default:
                return `${baseClasses} hover-lift hover-glow`;
        }
    };

    const getImageHeight = () => {
        switch (variant) {
            case 'compact':
                return 'h-32';
            case 'featured':
                return 'h-56';
            default:
                return 'h-48';
        }
    };

    return (
        <Link href={`/recipes/${recipe.id}`}>
            <Card className={`${getCardClasses()} ${className}`}>
                <div className="relative">
                    <img
                        src={recipe.image || '/images/recipe-placeholder.svg'}
                        alt={recipe.title}
                        className={`${getImageHeight()} w-full object-cover transition-transform duration-300 group-hover:scale-105`}
                    />
                    
                    {/* Category Badge */}
                    <Badge className="absolute left-3 top-3 bg-primary/90 text-white">
                        {recipe.category}
                    </Badge>
                    
                    {/* Rating Badge */}
                    <div className="absolute right-3 top-3 flex items-center rounded-md bg-black/70 px-2 py-1 text-sm text-white">
                        <Star className="fill-yellow-400 text-yellow-400 mr-1 h-3 w-3" />
                        {recipe.rating}
                    </div>
                    
                    {/* Featured Badge */}
                    {recipe.is_featured && (
                        <Badge className="absolute left-3 bottom-3 bg-gradient-hero text-white animate-pulse-glow">
                            Featured
                        </Badge>
                    )}
                </div>
                
                <div className="space-y-4 p-6">
                    {/* Title */}
                    <h3 className="text-lg font-semibold transition-colors group-hover:text-primary line-clamp-2">
                        {recipe.title}
                    </h3>
                    
                    {/* Description */}
                    <p className="text-sm leading-relaxed text-muted-foreground line-clamp-3">
                        {recipe.description}
                    </p>
                    
                    {/* Recipe Info */}
                    <div className="flex items-center justify-between text-sm text-muted-foreground">
                        <span className="flex items-center">
                            <Clock className="mr-1 h-4 w-4" />
                            {recipe.time}
                        </span>
                        <Badge variant="outline" className={getDifficultyColor(recipe.difficulty)}>
                            {recipe.difficulty}
                        </Badge>
                        <span>{recipe.reviews_count} reviews</span>
                    </div>
                    
                    {/* Engagement Stats */}
                    {showEngagement && (
                        <div className="flex items-center justify-between pt-2 border-t">
                            <div className="flex items-center space-x-4 text-xs text-muted-foreground">
                                <span className="flex items-center">
                                    <Eye className="mr-1 h-3 w-3" />
                                    {recipe.views_count || 0}
                                </span>
                                <span className="flex items-center">
                                    <Heart className="mr-1 h-3 w-3" />
                                    {recipe.likes_count || 0}
                                </span>
                                <span className="flex items-center">
                                    <Bookmark className="mr-1 h-3 w-3" />
                                    {recipe.saves_count || 0}
                                </span>
                            </div>
                        </div>
                    )}
                    
                    {/* Author */}
                    {recipe.user && (
                        <div className="text-xs text-muted-foreground">
                            By {recipe.user.first_name} {recipe.user.last_name}
                        </div>
                    )}
                </div>
            </Card>
        </Link>
    );
};
