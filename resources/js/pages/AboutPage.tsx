import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import AppLayout from '@/layout/AppLayout';
import { Head } from '@inertiajs/react';
import { ArrowRight, BookOpen, ChefHat, Globe, Heart, Leaf, Lightbulb, Star, Users } from 'lucide-react';

export default function AboutPage() {
    const values = [
        {
            icon: Users,
            title: 'Community First',
            description: 'We believe in the power of shared experiences and mutual support.',
            color: 'text-blue-600',
            bgColor: 'bg-blue-50',
        },
        {
            icon: Star,
            title: 'Quality Content',
            description: 'Every recipe, tip, and resource is carefully curated and tested.',
            color: 'text-yellow-600',
            bgColor: 'bg-yellow-50',
        },
        {
            icon: Globe,
            title: 'Accessibility',
            description: 'Cooking should be accessible to everyone, regardless of skill level.',
            color: 'text-green-600',
            bgColor: 'bg-green-50',
        },
        {
            icon: Leaf,
            title: 'Sustainability',
            description: 'We promote eco-friendly cooking practices and waste reduction.',
            color: 'text-emerald-600',
            bgColor: 'bg-emerald-50',
        },
        {
            icon: Lightbulb,
            title: 'Innovation',
            description: 'We embrace new techniques while respecting traditional methods.',
            color: 'text-purple-600',
            bgColor: 'bg-purple-50',
        },
    ];

    const teamMembers = [
        {
            name: 'Sarah Chen',
            role: 'Head Chef',
            expertise: 'Asian Fusion',
            image: '/images/recipe-placeholder.svg',
        },
        {
            name: 'Marco Rodriguez',
            role: 'Culinary Director',
            expertise: 'Mediterranean',
            image: '/images/recipe-placeholder.svg',
        },
        {
            name: 'Emma Thompson',
            role: 'Food Writer',
            expertise: 'Plant-Based',
            image: '/images/recipe-placeholder.svg',
        },
        {
            name: 'David Kim',
            role: 'Tech Lead',
            expertise: 'Platform Innovation',
            image: '/images/recipe-placeholder.svg',
        },
    ];

    const stats = [
        { number: '50K+', label: 'Active Cooks', icon: Users },
        { number: '10K+', label: 'Recipes Shared', icon: BookOpen },
        { number: '100+', label: 'Expert Chefs', icon: ChefHat },
        { number: '25+', label: 'Countries', icon: Globe },
    ];

    return (
        <AppLayout title="About Us - FoodFusion">
            <Head title="About Us - FoodFusion" />

            <div className="page-transition min-h-screen">
                {/* Hero Section */}
                <section className="relative bg-gradient-hero py-20">
                    <div className="container">
                        <div className="mx-auto max-w-4xl text-center text-white">
                            <div className="stagger-animation space-y-6">
                                <h1 className="animate-slide-up text-5xl font-bold leading-tight md:text-6xl">
                                    About <span className="text-transparent to-yellow-200 bg-gradient-to-r from-white bg-clip-text">FoodFusion</span>
                                </h1>
                                <p className="animate-fade-in text-xl leading-relaxed text-white/90">
                                    Discover our story, mission, and the passionate team behind your culinary journey.
                                </p>
                                <div className="animate-scale-in">
                                    <Badge className="border-white/30 bg-white/20 px-4 py-2 text-lg text-white">
                                        Founded in {new Date().getFullYear()}
                                    </Badge>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Stats Section */}
                <section className="bg-muted/30 py-16">
                    <div className="container">
                        <div className="grid grid-cols-2 gap-8 md:grid-cols-4">
                            {stats.map((stat, index) => (
                                <Card key={index} className="hover-lift animate-fade-in p-6 text-center">
                                    <div className="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-primary/10">
                                        <stat.icon className="h-8 w-8 text-primary" />
                                    </div>
                                    <div className="text-3xl font-bold text-primary">{stat.number}</div>
                                    <div className="text-sm text-muted-foreground">{stat.label}</div>
                                </Card>
                            ))}
                        </div>
                    </div>
                </section>

                {/* Our Story Section */}
                <section className="py-20">
                    <div className="container">
                        <div className="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
                            <div className="animate-slide-in-left space-y-6">
                                <div className="space-y-4">
                                    <Badge className="bg-primary/10 text-primary">Our Story</Badge>
                                    <h2 className="text-4xl font-bold">Born from Passion</h2>
                                </div>
                                <p className="text-lg leading-relaxed text-muted-foreground">
                                    FoodFusion was born from a simple belief: cooking is an art that brings people together. Founded in{' '}
                                    {new Date().getFullYear()}, we've created a platform where food enthusiasts from all walks of life can discover,
                                    create, and share extraordinary culinary experiences.
                                </p>
                                <div className="flex items-center space-x-4">
                                    <div className="flex -space-x-2">
                                        {teamMembers.slice(0, 3).map((member, index) => (
                                            <div
                                                key={index}
                                                className="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-primary/20"
                                            >
                                                <ChefHat className="h-5 w-5 text-primary" />
                                            </div>
                                        ))}
                                    </div>
                                    <span className="text-sm text-muted-foreground">Founded by passionate chefs</span>
                                </div>
                            </div>
                            <div className="animate-slide-in-right">
                                <Card className="hover-lift p-8">
                                    <div className="space-y-6">
                                        <div className="flex items-center space-x-3">
                                            <div className="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-hero">
                                                <Heart className="h-6 w-6 text-white" />
                                            </div>
                                            <div>
                                                <h3 className="font-semibold">Our Mission</h3>
                                                <p className="text-sm text-muted-foreground">Empowering culinary creativity</p>
                                            </div>
                                        </div>
                                        <blockquote className="text-lg italic text-muted-foreground">
                                            "We empower home cooks to explore diverse cuisines, master new techniques, and create memorable meals that
                                            nourish both body and soul."
                                        </blockquote>
                                    </div>
                                </Card>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Values Section */}
                <section className="bg-gradient-accent py-20">
                    <div className="container">
                        <div className="mb-16 text-center">
                            <Badge className="mb-4 bg-primary/10 text-primary">Our Values</Badge>
                            <h2 className="mb-6 text-4xl font-bold">What Drives Us</h2>
                            <p className="mx-auto max-w-2xl text-lg text-muted-foreground">
                                These core values guide everything we do, from recipe creation to community building.
                            </p>
                        </div>
                        <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                            {values.map((value, index) => (
                                <Card key={index} className="hover-lift animate-fade-in p-6">
                                    <div className="space-y-4">
                                        <div className={`h-12 w-12 rounded-lg ${value.bgColor} flex items-center justify-center`}>
                                            <value.icon className={`h-6 w-6 ${value.color}`} />
                                        </div>
                                        <h3 className="text-xl font-semibold">{value.title}</h3>
                                        <p className="text-muted-foreground">{value.description}</p>
                                    </div>
                                </Card>
                            ))}
                        </div>
                    </div>
                </section>

                {/* Team Section */}
                <section className="py-20">
                    <div className="container">
                        <div className="mb-16 text-center">
                            <Badge className="mb-4 bg-primary/10 text-primary">Meet Our Team</Badge>
                            <h2 className="mb-6 text-4xl font-bold">The People Behind FoodFusion</h2>
                            <p className="mx-auto max-w-2xl text-lg text-muted-foreground">
                                Our diverse team of chefs, food writers, and technology experts work together to bring you the best culinary content.
                            </p>
                        </div>
                        <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-4">
                            {teamMembers.map((member, index) => (
                                <Card key={index} className="hover-lift animate-fade-in p-6 text-center">
                                    <div className="space-y-4">
                                        <div className="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-gradient-hero">
                                            <ChefHat className="h-10 w-10 text-white" />
                                        </div>
                                        <div>
                                            <h3 className="font-semibold">{member.name}</h3>
                                            <p className="text-sm text-primary">{member.role}</p>
                                            <Badge variant="secondary" className="mt-2">
                                                {member.expertise}
                                            </Badge>
                                        </div>
                                    </div>
                                </Card>
                            ))}
                        </div>
                    </div>
                </section>

                {/* Call to Action */}
                <section className="bg-gradient-hero py-20">
                    <div className="container text-center">
                        <div className="mx-auto max-w-3xl space-y-6 text-white">
                            <h2 className="text-4xl font-bold">Ready to Join Our Community?</h2>
                            <p className="text-xl leading-relaxed text-white/90">
                                Join thousands of food lovers who are discovering new flavors, mastering techniques, and creating unforgettable meals
                                every day.
                            </p>
                            <div className="flex flex-col justify-center gap-4 sm:flex-row">
                                <Button size="lg" className="hover-lift bg-white text-primary hover:bg-white/90">
                                    Get Started Today
                                    <ArrowRight className="ml-2 h-5 w-5" />
                                </Button>
                                <Button size="lg" variant="outline" className="hover-lift border-white text-white hover:bg-white hover:text-primary">
                                    Explore Recipes
                                </Button>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </AppLayout>
    );
}
