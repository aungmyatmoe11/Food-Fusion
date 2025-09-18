import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import AppLayout from '@/layout/AppLayout';
import { Head } from '@inertiajs/react';
import { BookOpen, Globe, Leaf, Play, Recycle, Zap } from 'lucide-react';

export default function EducationalResourcesPage() {
    const resources = [
        {
            id: 1,
            title: 'Sustainable Cooking Practices',
            description: 'Learn how to reduce your environmental impact while cooking delicious meals.',
            type: 'Article',
            icon: Leaf,
            category: 'Sustainability',
            readTime: '8 min read',
        },
        {
            id: 2,
            title: 'Food Waste Reduction Guide',
            description: 'Practical strategies to minimize food waste in your kitchen and save money.',
            type: 'Guide',
            icon: Recycle,
            category: 'Waste Reduction',
            readTime: '12 min read',
        },
        {
            id: 3,
            title: 'Energy-Efficient Cooking',
            description: 'Tips for cooking with less energy while maintaining great results.',
            type: 'Video',
            icon: Zap,
            category: 'Energy',
            readTime: '15 min watch',
        },
        {
            id: 4,
            title: 'Local Sourcing Benefits',
            description: 'Understanding the environmental and economic benefits of local ingredients.',
            type: 'Infographic',
            icon: Globe,
            category: 'Local Food',
            readTime: '5 min read',
        },
        {
            id: 5,
            title: 'Seasonal Cooking Calendar',
            description: 'Year-round guide to cooking with seasonal ingredients.',
            type: 'Reference',
            icon: BookOpen,
            category: 'Seasonal',
            readTime: '10 min read',
        },
        {
            id: 6,
            title: 'Composting for Cooks',
            description: 'Turn your kitchen scraps into garden gold with proper composting techniques.',
            type: 'Tutorial',
            icon: Play,
            category: 'Composting',
            readTime: '20 min watch',
        },
    ];

    return (
        <AppLayout title="Educational Resources - FoodFusion">
            <Head title="Educational Resources - FoodFusion" />

            <div className="min-h-screen py-16">
                <div className="container">
                    <div className="mb-12 text-center">
                        <h1 className="mb-6 text-4xl font-bold md:text-5xl">Educational Resources</h1>
                        <p className="mx-auto max-w-2xl text-xl leading-relaxed text-muted-foreground">
                            Expand your knowledge beyond cooking with our educational content on sustainability, renewable energy, and environmental
                            responsibility in the kitchen.
                        </p>
                    </div>

                    <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                        {resources.map((resource) => {
                            const IconComponent = resource.icon;
                            return (
                                <Card key={resource.id} className="group cursor-pointer p-6 transition-shadow hover:shadow-warm">
                                    <div className="space-y-4">
                                        <div className="flex items-start justify-between">
                                            <div className="rounded-lg bg-herb/10 p-3">
                                                <IconComponent className="h-6 w-6 text-herb" />
                                            </div>
                                            <Badge variant="secondary">{resource.category}</Badge>
                                        </div>

                                        <div>
                                            <h3 className="mb-2 text-lg font-semibold transition-colors group-hover:text-primary">
                                                {resource.title}
                                            </h3>
                                            <p className="mb-4 text-sm leading-relaxed text-muted-foreground">{resource.description}</p>
                                            <div className="flex items-center justify-between text-sm text-muted-foreground">
                                                <span>{resource.type}</span>
                                                <span>{resource.readTime}</span>
                                            </div>
                                        </div>

                                        <Button
                                            variant="outline"
                                            className="w-full transition-colors group-hover:bg-primary group-hover:text-primary-foreground"
                                        >
                                            Read More
                                        </Button>
                                    </div>
                                </Card>
                            );
                        })}
                    </div>

                    <div className="mt-16">
                        <Card className="bg-gradient-accent p-8">
                            <div className="text-center">
                                <h2 className="mb-4 text-2xl font-bold">Our Commitment to Sustainability</h2>
                                <p className="mx-auto mb-6 max-w-3xl text-muted-foreground">
                                    At FoodFusion, we believe that great cooking goes hand in hand with environmental responsibility. Our educational
                                    resources help you make informed choices that benefit both your health and the planet.
                                </p>
                                <div className="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                                    <div className="text-center">
                                        <div className="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-primary/10">
                                            <Leaf className="h-8 w-8 text-primary" />
                                        </div>
                                        <h3 className="mb-2 font-semibold">Sustainable Practices</h3>
                                        <p className="text-sm text-muted-foreground">Learn eco-friendly cooking methods</p>
                                    </div>
                                    <div className="text-center">
                                        <div className="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-herb/10">
                                            <Recycle className="h-8 w-8 text-herb" />
                                        </div>
                                        <h3 className="mb-2 font-semibold">Waste Reduction</h3>
                                        <p className="text-sm text-muted-foreground">Minimize food waste and save money</p>
                                    </div>
                                    <div className="text-center">
                                        <div className="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-spice/10">
                                            <Globe className="h-8 w-8 text-spice" />
                                        </div>
                                        <h3 className="mb-2 font-semibold">Local Sourcing</h3>
                                        <p className="text-sm text-muted-foreground">Support local farmers and reduce carbon footprint</p>
                                    </div>
                                </div>
                            </div>
                        </Card>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
