import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import AppLayout from '@/layout/AppLayout';
import { Head } from '@inertiajs/react';
import { BookOpen, Download, FileText, Play } from 'lucide-react';

export default function CulinaryResourcesPage() {
    const resources = [
        {
            id: 1,
            title: 'Essential Knife Skills Guide',
            description: 'Master the fundamental knife techniques every cook should know.',
            type: 'PDF Guide',
            icon: FileText,
            category: 'Techniques',
            downloads: 1250,
        },
        {
            id: 2,
            title: 'Cooking Temperature Chart',
            description: 'Complete reference for cooking temperatures and doneness levels.',
            type: 'Reference Card',
            icon: FileText,
            category: 'Reference',
            downloads: 890,
        },
        {
            id: 3,
            title: 'Basic Sauces Masterclass',
            description: 'Learn to make the five mother sauces and their variations.',
            type: 'Video Tutorial',
            icon: Play,
            category: 'Video',
            downloads: 2100,
        },
        {
            id: 4,
            title: 'Herb & Spice Guide',
            description: 'Comprehensive guide to herbs, spices, and flavor combinations.',
            type: 'E-Book',
            icon: BookOpen,
            category: 'Guide',
            downloads: 1560,
        },
        {
            id: 5,
            title: 'Meal Prep Templates',
            description: 'Printable templates for planning your weekly meals.',
            type: 'Template',
            icon: FileText,
            category: 'Planning',
            downloads: 980,
        },
        {
            id: 6,
            title: 'Wine Pairing Basics',
            description: 'Learn the fundamentals of pairing wine with food.',
            type: 'Video Tutorial',
            icon: Play,
            category: 'Video',
            downloads: 1340,
        },
    ];

    return (
        <AppLayout title="Culinary Resources - FoodFusion">
            <Head title="Culinary Resources - FoodFusion" />

            <div className="min-h-screen py-16">
                <div className="container">
                    <div className="mb-12 text-center">
                        <h1 className="mb-6 text-4xl font-bold md:text-5xl">Culinary Resources</h1>
                        <p className="mx-auto max-w-2xl text-xl leading-relaxed text-muted-foreground">
                            Download our free resources to enhance your cooking skills. From technique guides to reference charts, we have everything
                            you need to become a better cook.
                        </p>
                    </div>

                    <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                        {resources.map((resource) => {
                            const IconComponent = resource.icon;
                            return (
                                <Card key={resource.id} className="p-6 transition-shadow hover:shadow-warm">
                                    <div className="space-y-4">
                                        <div className="flex items-start justify-between">
                                            <div className="rounded-lg bg-primary/10 p-3">
                                                <IconComponent className="h-6 w-6 text-primary" />
                                            </div>
                                            <Badge variant="secondary">{resource.category}</Badge>
                                        </div>

                                        <div>
                                            <h3 className="mb-2 text-lg font-semibold">{resource.title}</h3>
                                            <p className="mb-4 text-sm leading-relaxed text-muted-foreground">{resource.description}</p>
                                            <div className="mb-4 flex items-center justify-between text-sm text-muted-foreground">
                                                <span>{resource.type}</span>
                                                <span>{resource.downloads} downloads</span>
                                            </div>
                                        </div>

                                        <Button className="w-full bg-gradient-hero hover:opacity-90">
                                            <Download className="mr-2 h-4 w-4" />
                                            Download Free
                                        </Button>
                                    </div>
                                </Card>
                            );
                        })}
                    </div>

                    <div className="mt-12 text-center">
                        <Card className="mx-auto max-w-2xl p-8">
                            <h2 className="mb-4 text-2xl font-bold">Want More Resources?</h2>
                            <p className="mb-6 text-muted-foreground">
                                Join our community to access exclusive content, advanced tutorials, and personalized cooking guidance.
                            </p>
                            <Button size="lg" className="bg-gradient-hero hover:opacity-90">
                                Join FoodFusion Community
                            </Button>
                        </Card>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
