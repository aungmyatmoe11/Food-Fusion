import { JoinUsModal } from '@/components/auth/JoinUsModal';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { Carousel, CarouselItem } from '@/components/ui/carousel';
import AppLayout from '@/layout/AppLayout';
import { Head, Link, router } from '@inertiajs/react';
import { ArrowRight, Calendar, Clock, MapPin, Star, Users } from 'lucide-react';
import { useState } from 'react';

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
}

interface Event {
    id: number;
    title: string;
    event_date: string;
    time: string;
    location: string;
    max_participants: number;
    current_participants: number;
}

interface NewsArticle {
    id: number;
    title: string;
    summary: string;
    read_time: string;
    category: string;
}

interface HomePageProps {
    featuredRecipes: Recipe[];
    upcomingEvents: Event[];
    culinaryNews: NewsArticle[];
}

export default function HomePage({ featuredRecipes, upcomingEvents, culinaryNews }: HomePageProps) {
    const [isJoinUsOpen, setIsJoinUsOpen] = useState(false);

    return (
        <AppLayout title="Home - FoodFusion">
            <Head title="Home - FoodFusion" />

            <div className="page-transition min-h-screen">
                {/* Hero Section */}
                <section
                    className="relative flex h-[600px] items-center bg-cover bg-center"
                    style={{
                        backgroundImage: `url('/images/hero-cooking.svg')`,
                    }}
                >
                    <div className="bg-black/50 absolute inset-0"></div>
                    <div className="container relative z-10 text-white">
                        <div className="stagger-animation max-w-2xl space-y-6">
                            <h1 className="animate-slide-up text-5xl font-bold leading-tight md:text-6xl">
                                Welcome to <span className="text-transparent animate-pulse-glow bg-gradient-hero bg-clip-text">FoodFusion</span>
                            </h1>
                            <p className="animate-fade-in text-xl leading-relaxed text-white/90">
                                Discover, create, and share extraordinary culinary experiences. Join our community of passionate food enthusiasts and
                                elevate your cooking journey.
                            </p>
                            <div className="animate-scale-in flex flex-col gap-4 sm:flex-row">
                                <Button
                                    size="lg"
                                    className="hover-lift hover-glow bg-gradient-hero px-8 text-lg"
                                    onClick={() => setIsJoinUsOpen(true)}
                                >
                                    Join Our Community
                                    <ArrowRight className="animate-float-right ml-2 h-5 w-5" />
                                </Button>
                                <Button
                                    size="lg"
                                    variant="outline"
                                    className="hover-lift hover-glow border-white px-8 text-lg text-primary hover:bg-white hover:text-primary"
                                    onClick={() => router.visit('/recipes')}
                                >
                                    Explore Recipes
                                </Button>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Mission Statement */}
                <section className="bg-gradient-accent py-16">
                    <div className="container text-center">
                        <div className="mx-auto max-w-3xl space-y-6">
                            <h2 className="text-3xl font-bold md:text-4xl">Our Culinary Mission</h2>
                            <p className="text-lg leading-relaxed text-muted-foreground">
                                At FoodFusion, we believe that cooking is an art that brings people together. Our platform empowers home cooks to
                                explore diverse cuisines, master new techniques, and create memorable meals that nourish both body and soul. Whether
                                you're a beginner or a seasoned chef, we're here to inspire your culinary creativity.
                            </p>
                            <div className="mt-12 grid grid-cols-1 gap-8 md:grid-cols-3">
                                <div className="space-y-3 text-center">
                                    <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-primary/10">
                                        <Users className="h-8 w-8 text-primary" />
                                    </div>
                                    <h3 className="text-lg font-semibold">Community Driven</h3>
                                    <p className="text-muted-foreground">Connect with fellow food lovers and share your passion</p>
                                </div>
                                <div className="space-y-3 text-center">
                                    <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-herb/10">
                                        <Star className="h-8 w-8 text-herb" />
                                    </div>
                                    <h3 className="text-lg font-semibold">Expert Guidance</h3>
                                    <p className="text-muted-foreground">Learn from professional chefs and experienced cooks</p>
                                </div>
                                <div className="space-y-3 text-center">
                                    <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-spice/10">
                                        <Clock className="h-8 w-8 text-spice" />
                                    </div>
                                    <h3 className="text-lg font-semibold">Always Fresh</h3>
                                    <p className="text-muted-foreground">New recipes, tips, and techniques added daily</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Featured Recipes */}
                <section className="py-16">
                    <div className="container">
                        <div className="mb-12 text-center">
                            <h2 className="mb-4 text-3xl font-bold md:text-4xl">Featured Recipes</h2>
                            <p className="mx-auto max-w-2xl text-lg text-muted-foreground">
                                Discover our curated selection of extraordinary recipes, tested and loved by our community.
                            </p>
                        </div>

                        <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                            {featuredRecipes.map((recipe) => (
                                <Link key={recipe.id} href={`/recipes/${recipe.id}`}>
                                    <Card className="hover-lift group cursor-pointer overflow-hidden transition-shadow hover:shadow-warm">
                                        <div className="relative">
                                            <img
                                                src={recipe.image || '/images/recipe-placeholder.svg'}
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
                                        </div>
                                    </Card>
                                </Link>
                            ))}
                        </div>

                        <div className="mt-12 text-center">
                            <Link href="/recipes">
                                <Button size="lg" variant="outline" className="hover-lift hover:bg-primary hover:text-primary-foreground">
                                    View All Recipes
                                    <ArrowRight className="ml-2 h-5 w-5" />
                                </Button>
                            </Link>
                        </div>
                    </div>
                </section>

                {/* News Feed */}
                <section className="bg-muted/30 py-16">
                    <div className="container">
                        <div className="mb-12 text-center">
                            <h2 className="mb-4 text-3xl font-bold md:text-4xl">Culinary News & Tips</h2>
                            <p className="mx-auto max-w-2xl text-lg text-muted-foreground">
                                Stay updated with the latest culinary trends, techniques, and community highlights.
                            </p>
                        </div>

                        <div className="grid grid-cols-1 gap-8 md:grid-cols-3">
                            {culinaryNews.map((article) => (
                                <Card key={article.id} className="group cursor-pointer p-6 transition-shadow hover:shadow-soft">
                                    <div className="space-y-4">
                                        <div className="flex items-start justify-between">
                                            <Badge variant="secondary">{article.category}</Badge>
                                            <span className="text-xs text-muted-foreground">{article.read_time}</span>
                                        </div>
                                        <h3 className="text-lg font-semibold leading-tight transition-colors group-hover:text-primary">
                                            {article.title}
                                        </h3>
                                        <p className="text-sm leading-relaxed text-muted-foreground">{article.summary}</p>
                                        <Button variant="ghost" size="sm" className="h-auto p-0 text-primary hover:text-primary/80">
                                            Read More <ArrowRight className="ml-1 h-3 w-3" />
                                        </Button>
                                    </div>
                                </Card>
                            ))}
                        </div>
                    </div>
                </section>

                {/* Upcoming Events Carousel */}
                <section className="py-16">
                    <div className="container">
                        <div className="mb-12 text-center">
                            <h2 className="mb-4 text-3xl font-bold md:text-4xl">Upcoming Cooking Events</h2>
                            <p className="mx-auto max-w-2xl text-lg text-muted-foreground">
                                Join our interactive workshops, challenges, and community events to enhance your culinary skills.
                            </p>
                        </div>

                        <Carousel className="mx-auto max-w-4xl" autoPlay={true} autoPlayInterval={4000}>
                            {upcomingEvents.map((event) => (
                                <CarouselItem key={event.id}>
                                    <Card key={event.id} className="p-6 transition-shadow hover:shadow-warm">
                                        <div className="space-y-4">
                                            <div className="flex items-start justify-between">
                                                <Badge className="border-herb/20 bg-herb/10 text-herb">Event</Badge>
                                                <div className="text-right text-sm text-muted-foreground">
                                                    <div className="flex items-center">
                                                        <Users className="mr-1 h-3 w-3" />
                                                        {event.current_participants}/{event.max_participants}
                                                    </div>
                                                </div>
                                            </div>

                                            <h3 className="text-lg font-semibold">{event.title}</h3>

                                            <div className="space-y-2 text-sm text-muted-foreground">
                                                <div className="flex items-center">
                                                    <Calendar className="mr-2 h-4 w-4" />
                                                    {new Date(event.event_date).toLocaleDateString()} at {event.time}
                                                </div>
                                                <div className="flex items-center">
                                                    <MapPin className="mr-2 h-4 w-4" />
                                                    {event.location}
                                                </div>
                                            </div>

                                            <div className="pt-2">
                                                <div className="h-2 w-full rounded-full bg-muted">
                                                    <div
                                                        className="h-2 rounded-full bg-gradient-hero transition-all duration-300"
                                                        style={{
                                                            width: `${(event.current_participants / event.max_participants) * 100}%`,
                                                        }}
                                                    ></div>
                                                </div>
                                                <p className="mt-1 text-xs text-muted-foreground">
                                                    {event.max_participants - event.current_participants} spots remaining
                                                </p>
                                            </div>

                                            <Button className="w-full bg-gradient-hero hover:opacity-90">Register Now</Button>
                                        </div>
                                    </Card>
                                </CarouselItem>
                            ))}
                        </Carousel>
                    </div>
                </section>

                {/* Call to Action */}
                <section
                    className="relative bg-cover bg-center py-20"
                    style={{
                        backgroundImage: `url('/images/recipe-collection.svg')`,
                    }}
                >
                    <div className="absolute inset-0 bg-chocolate/80"></div>
                    <div className="container relative z-10 text-center">
                        <div className="mx-auto max-w-3xl space-y-6 text-white">
                            <h2 className="text-3xl font-bold md:text-4xl">Ready to Start Your Culinary Journey?</h2>
                            <p className="text-xl leading-relaxed text-white/90">
                                Join thousands of food enthusiasts who are discovering new flavors, mastering techniques, and creating unforgettable
                                meals every day.
                            </p>
                            <div className="flex flex-col justify-center gap-4 sm:flex-row">
                                <Button
                                    size="lg"
                                    className="hover-lift hover-glow bg-gradient-hero px-8 text-lg"
                                    onClick={() => setIsJoinUsOpen(true)}
                                >
                                    Join FoodFusion Today
                                    <ArrowRight className="animate-float-right ml-2 h-5 w-5" />
                                </Button>
                                <Button
                                    size="lg"
                                    variant="outline"
                                    className="hover-scale hover-lift hover-glow border-white px-8 text-lg text-white hover:bg-white hover:text-chocolate"
                                    onClick={() => router.visit('/recipes')}
                                >
                                    Explore Free Recipes
                                </Button>
                            </div>
                        </div>
                    </div>
                </section>

                <JoinUsModal isOpen={isJoinUsOpen} onClose={() => setIsJoinUsOpen(false)} />
            </div>
        </AppLayout>
    );
}
