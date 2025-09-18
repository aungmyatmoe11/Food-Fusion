import { Link } from '@inertiajs/react';
import { ChefHat, Facebook, Instagram, Twitter, Youtube } from 'lucide-react';
import React from 'react';

export const Footer: React.FC = () => {
    return (
        <footer className="bg-chocolate text-white">
            <div className="container py-12">
                <div className="grid grid-cols-1 gap-8 md:grid-cols-4">
                    {/* Brand Section */}
                    <div className="space-y-4">
                        <div className="flex items-center space-x-2">
                            <ChefHat className="h-8 w-8 text-primary" />
                            <span className="text-2xl font-bold">FoodFusion</span>
                        </div>
                        <p className="text-sm leading-relaxed text-white/80">
                            Discover, create, and share extraordinary culinary experiences. Join our community of passionate food enthusiasts.
                        </p>
                        <div className="flex space-x-4">
                            <a href="#" className="text-white/60 transition-colors hover:text-white">
                                <Facebook className="h-5 w-5" />
                            </a>
                            <a href="#" className="text-white/60 transition-colors hover:text-white">
                                <Twitter className="h-5 w-5" />
                            </a>
                            <a href="#" className="text-white/60 transition-colors hover:text-white">
                                <Instagram className="h-5 w-5" />
                            </a>
                            <a href="#" className="text-white/60 transition-colors hover:text-white">
                                <Youtube className="h-5 w-5" />
                            </a>
                        </div>
                    </div>

                    {/* Quick Links */}
                    <div className="space-y-4">
                        <h3 className="text-lg font-semibold">Quick Links</h3>
                        <ul className="space-y-2 text-sm">
                            <li>
                                <Link href="/about" className="text-white/80 transition-colors hover:text-white">
                                    About Us
                                </Link>
                            </li>
                            <li>
                                <Link href="/recipes" className="text-white/80 transition-colors hover:text-white">
                                    Recipe Collection
                                </Link>
                            </li>
                            <li>
                                <Link href="/community" className="text-white/80 transition-colors hover:text-white">
                                    Community Cookbook
                                </Link>
                            </li>
                            <li>
                                <Link href="/contact" className="text-white/80 transition-colors hover:text-white">
                                    Contact Us
                                </Link>
                            </li>
                        </ul>
                    </div>

                    {/* Resources */}
                    <div className="space-y-4">
                        <h3 className="text-lg font-semibold">Resources</h3>
                        <ul className="space-y-2 text-sm">
                            <li>
                                <Link href="/culinary-resources" className="text-white/80 transition-colors hover:text-white">
                                    Culinary Resources
                                </Link>
                            </li>
                            <li>
                                <Link href="/educational-resources" className="text-white/80 transition-colors hover:text-white">
                                    Educational Resources
                                </Link>
                            </li>
                            <li>
                                <Link href="/privacy" className="text-white/80 transition-colors hover:text-white">
                                    Privacy Policy
                                </Link>
                            </li>
                            <li>
                                <Link href="/cookies" className="text-white/80 transition-colors hover:text-white">
                                    Cookie Policy
                                </Link>
                            </li>
                        </ul>
                    </div>

                    {/* Newsletter */}
                    <div className="space-y-4">
                        <h3 className="text-lg font-semibold">Stay Updated</h3>
                        <p className="text-sm text-white/80">Subscribe to our newsletter for the latest recipes, tips, and culinary events.</p>
                        <div className="flex">
                            <input
                                type="email"
                                placeholder="Enter your email"
                                className="flex-1 rounded-l-md border border-white/20 bg-white/10 px-3 py-2 text-sm placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-primary"
                            />
                            <button className="rounded-r-md bg-primary px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-primary/90">
                                Subscribe
                            </button>
                        </div>
                    </div>
                </div>

                <div className="mt-8 border-t border-white/20 pt-8 text-center text-sm text-white/60">
                    <p>&copy; {new Date().getFullYear()} FoodFusion. All rights reserved. Made with ❤️ for food lovers everywhere.</p>
                </div>
            </div>
        </footer>
    );
};
