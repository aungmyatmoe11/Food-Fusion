import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Link, useForm } from '@inertiajs/react';
import { ChefHat, Eye, EyeOff } from 'lucide-react';
import React, { useState } from 'react';

interface JoinUsModalProps {
    isOpen: boolean;
    onClose: () => void;
    onSwitchToLogin?: () => void;
}

export const JoinUsModal: React.FC<JoinUsModalProps> = ({ isOpen, onClose, onSwitchToLogin }) => {
    const [showPassword, setShowPassword] = useState(false);

    const { data, setData, post, processing, errors, reset } = useForm({
        first_name: '',
        last_name: '',
        email: '',
        password: '',
        password_confirmation: '',
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        post('/register', {
            onSuccess: () => {
                reset();
                onClose();
            },
        });
    };

    return (
        <Dialog open={isOpen} onOpenChange={onClose}>
            <DialogContent className="sm:max-w-md">
                <DialogHeader className="space-y-3 text-center">
                    <div className="flex justify-center">
                        <div className="rounded-full bg-gradient-hero p-3">
                            <ChefHat className="h-8 w-8 text-white" />
                        </div>
                    </div>
                    <DialogTitle className="text-2xl font-bold">Join FoodFusion</DialogTitle>
                    <p className="text-muted-foreground">
                        Start your culinary journey with us. Share recipes, learn techniques, and connect with fellow food enthusiasts.
                    </p>
                </DialogHeader>

                <form onSubmit={handleSubmit} className="mt-6 space-y-4">
                    <div className="grid grid-cols-2 gap-4">
                        <div className="space-y-2">
                            <Label htmlFor="first_name">First Name</Label>
                            <Input
                                id="first_name"
                                value={data.first_name}
                                onChange={(e) => setData('first_name', e.target.value)}
                                placeholder="Enter your first name"
                                required
                            />
                            {errors.first_name && <p className="text-sm text-destructive">{errors.first_name}</p>}
                        </div>
                        <div className="space-y-2">
                            <Label htmlFor="last_name">Last Name</Label>
                            <Input
                                id="last_name"
                                value={data.last_name}
                                onChange={(e) => setData('last_name', e.target.value)}
                                placeholder="Enter your last name"
                                required
                            />
                            {errors.last_name && <p className="text-sm text-destructive">{errors.last_name}</p>}
                        </div>
                    </div>

                    <div className="space-y-2">
                        <Label htmlFor="email">Email</Label>
                        <Input
                            id="email"
                            type="email"
                            value={data.email}
                            onChange={(e) => setData('email', e.target.value)}
                            placeholder="Enter your email address"
                            required
                        />
                        {errors.email && <p className="text-sm text-destructive">{errors.email}</p>}
                    </div>

                    <div className="space-y-2">
                        <Label htmlFor="password">Password</Label>
                        <div className="relative">
                            <Input
                                id="password"
                                type={showPassword ? 'text' : 'password'}
                                value={data.password}
                                onChange={(e) => setData('password', e.target.value)}
                                placeholder="Create a secure password"
                                required
                            />
                            <button
                                type="button"
                                onClick={() => setShowPassword(!showPassword)}
                                className="absolute right-3 top-1/2 -translate-y-1/2 transform text-muted-foreground hover:text-foreground"
                            >
                                {showPassword ? <EyeOff className="h-4 w-4" /> : <Eye className="h-4 w-4" />}
                            </button>
                        </div>
                        {errors.password && <p className="text-sm text-destructive">{errors.password}</p>}
                    </div>

                    <div className="space-y-2">
                        <Label htmlFor="password_confirmation">Confirm Password</Label>
                        <Input
                            id="password_confirmation"
                            type="password"
                            value={data.password_confirmation}
                            onChange={(e) => setData('password_confirmation', e.target.value)}
                            placeholder="Confirm your password"
                            required
                        />
                    </div>

                    <div className="flex flex-col space-y-3 pt-4">
                        <Button type="submit" disabled={processing} className="w-full bg-gradient-hero transition-opacity hover:opacity-90">
                            {processing ? 'Creating Account...' : 'Join FoodFusion'}
                        </Button>
                        <Button type="button" variant="outline" onClick={onClose} className="w-full">
                            Cancel
                        </Button>
                    </div>

                    <div className="pt-2 text-center text-xs text-muted-foreground">
                        Already have an account?{' '}
                        <button
                            type="button"
                            className="text-primary hover:underline"
                            onClick={() => {
                                onClose();
                                onSwitchToLogin?.();
                            }}
                        >
                            Sign In
                        </button>
                    </div>

                    <div className="pt-2 text-center text-xs text-muted-foreground">
                        By joining, you agree to our{' '}
                        <Link href="/privacy" className="text-primary hover:underline">
                            Privacy Policy
                        </Link>{' '}
                        and{' '}
                        <Link href="/cookies" className="text-primary hover:underline">
                            Cookie Policy
                        </Link>
                    </div>
                </form>
            </DialogContent>
        </Dialog>
    );
};
