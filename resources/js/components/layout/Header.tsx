import { JoinUsModal } from '@/components/auth/JoinUsModal';
import { LoginModal } from '@/components/auth/LoginModal';
import { Button } from '@/components/ui/button';
import { Link, usePage } from '@inertiajs/react';
import { ChefHat, Menu, User, X } from 'lucide-react';
import React, { useState } from 'react';

const navItems = [
    { name: 'Home', path: '/' },
    { name: 'About Us', path: '/about' },
    { name: 'Recipe Collection', path: '/recipes' },
    { name: 'Community Cookbook', path: '/community' },
    { name: 'Contact Us', path: '/contact' },
    { name: 'Culinary Resources', path: '/culinary-resources' },
    { name: 'Educational Resources', path: '/educational-resources' },
];

export const Header: React.FC = () => {
    const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
    const [isJoinUsOpen, setIsJoinUsOpen] = useState(false);
    const [isLoginOpen, setIsLoginOpen] = useState(false);
    const { url } = usePage();

    const isActivePath = (path: string) => url === path;

    return (
        <>
            <header className="sticky top-0 z-50 w-full border-b bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/60">
                <div className="container flex h-16 items-center justify-between">
                    {/* Logo */}
                    <Link href="/" className="flex items-center space-x-2">
                        <ChefHat className="h-8 w-8 text-primary" />
                        <span className="text-transparent bg-gradient-hero bg-clip-text text-2xl font-bold">FoodFusion</span>
                    </Link>

                    {/* Desktop Navigation */}
                    <nav className="hidden items-center space-x-6 text-sm font-medium lg:flex">
                        {navItems.map((item) => (
                            <Link
                                key={item.path}
                                href={item.path}
                                className={`transition-colors hover:text-primary ${
                                    isActivePath(item.path) ? 'border-b-2 border-primary text-primary' : 'text-muted-foreground'
                                }`}
                            >
                                {item.name}
                            </Link>
                        ))}
                    </nav>

                    {/* Desktop Auth Buttons */}
                    <div className="hidden items-center space-x-4 lg:flex">
                        <Button variant="ghost" size="sm" onClick={() => setIsLoginOpen(true)} className="text-foreground hover:text-primary">
                            <User className="mr-2 h-4 w-4" />
                            Login
                        </Button>
                        <Button size="sm" onClick={() => setIsJoinUsOpen(true)} className="bg-gradient-hero transition-opacity hover:opacity-90">
                            Join Us
                        </Button>
                    </div>

                    {/* Mobile Menu Button */}
                    <button className="lg:hidden" onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)} aria-label="Toggle menu">
                        {isMobileMenuOpen ? <X className="h-6 w-6" /> : <Menu className="h-6 w-6" />}
                    </button>
                </div>

                {/* Mobile Navigation */}
                {isMobileMenuOpen && (
                    <div className="border-t bg-background lg:hidden">
                        <nav className="container space-y-3 py-4">
                            {navItems.map((item) => (
                                <Link
                                    key={item.path}
                                    href={item.path}
                                    className={`block py-2 text-sm font-medium transition-colors hover:text-primary ${
                                        isActivePath(item.path) ? 'text-primary' : 'text-muted-foreground'
                                    }`}
                                    onClick={() => setIsMobileMenuOpen(false)}
                                >
                                    {item.name}
                                </Link>
                            ))}
                            <div className="space-y-2 pt-3">
                                <Button
                                    variant="outline"
                                    className="w-full"
                                    onClick={() => {
                                        setIsLoginOpen(true);
                                        setIsMobileMenuOpen(false);
                                    }}
                                >
                                    <User className="mr-2 h-4 w-4" />
                                    Login
                                </Button>
                                <Button
                                    className="w-full bg-gradient-hero"
                                    onClick={() => {
                                        setIsJoinUsOpen(true);
                                        setIsMobileMenuOpen(false);
                                    }}
                                >
                                    Join Us
                                </Button>
                            </div>
                        </nav>
                    </div>
                )}
            </header>

            {/* Modals */}
            <JoinUsModal isOpen={isJoinUsOpen} onClose={() => setIsJoinUsOpen(false)} />
            <LoginModal isOpen={isLoginOpen} onClose={() => setIsLoginOpen(false)} />
        </>
    );
};
