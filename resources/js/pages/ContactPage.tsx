import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layout/AppLayout';
import { Head } from '@inertiajs/react';
import { Clock, Mail, MapPin, Phone } from 'lucide-react';

export default function ContactPage() {
    return (
        <AppLayout title="Contact Us - FoodFusion">
            <Head title="Contact Us - FoodFusion" />

            <div className="min-h-screen py-16">
                <div className="container">
                    <div className="mb-12 text-center">
                        <h1 className="mb-6 text-4xl font-bold md:text-5xl">Contact Us</h1>
                        <p className="mx-auto max-w-2xl text-xl leading-relaxed text-muted-foreground">
                            Have a question, suggestion, or just want to say hello? We'd love to hear from you!
                        </p>
                    </div>

                    <div className="grid grid-cols-1 gap-12 lg:grid-cols-2">
                        {/* Contact Form */}
                        <Card className="p-8">
                            <h2 className="mb-6 text-2xl font-bold">Send us a Message</h2>
                            <form className="space-y-6">
                                <div className="grid grid-cols-1 gap-4 md:grid-cols-2">
                                    <div className="space-y-2">
                                        <Label htmlFor="first_name">First Name</Label>
                                        <Input id="first_name" placeholder="Enter your first name" required />
                                    </div>
                                    <div className="space-y-2">
                                        <Label htmlFor="last_name">Last Name</Label>
                                        <Input id="last_name" placeholder="Enter your last name" required />
                                    </div>
                                </div>

                                <div className="space-y-2">
                                    <Label htmlFor="email">Email</Label>
                                    <Input id="email" type="email" placeholder="Enter your email address" required />
                                </div>

                                <div className="space-y-2">
                                    <Label htmlFor="subject">Subject</Label>
                                    <Input id="subject" placeholder="What's this about?" required />
                                </div>

                                <div className="space-y-2">
                                    <Label htmlFor="message">Message</Label>
                                    <textarea
                                        id="message"
                                        rows={6}
                                        className="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                        placeholder="Tell us what's on your mind..."
                                        required
                                    />
                                </div>

                                <Button type="submit" className="w-full bg-gradient-hero hover:opacity-90">
                                    Send Message
                                </Button>
                            </form>
                        </Card>

                        {/* Contact Information */}
                        <div className="space-y-8">
                            <Card className="p-8">
                                <h2 className="mb-6 text-2xl font-bold">Get in Touch</h2>
                                <div className="space-y-6">
                                    <div className="flex items-start space-x-4">
                                        <Mail className="mt-1 h-6 w-6 text-primary" />
                                        <div>
                                            <h3 className="font-semibold">Email</h3>
                                            <p className="text-muted-foreground">hello@foodfusion.com</p>
                                            <p className="text-muted-foreground">support@foodfusion.com</p>
                                        </div>
                                    </div>

                                    <div className="flex items-start space-x-4">
                                        <Phone className="mt-1 h-6 w-6 text-primary" />
                                        <div>
                                            <h3 className="font-semibold">Phone</h3>
                                            <p className="text-muted-foreground">+1 (555) 123-4567</p>
                                            <p className="text-muted-foreground">Mon-Fri 9AM-6PM EST</p>
                                        </div>
                                    </div>

                                    <div className="flex items-start space-x-4">
                                        <MapPin className="mt-1 h-6 w-6 text-primary" />
                                        <div>
                                            <h3 className="font-semibold">Address</h3>
                                            <p className="text-muted-foreground">
                                                123 Culinary Street
                                                <br />
                                                Food City, FC 12345
                                                <br />
                                                United States
                                            </p>
                                        </div>
                                    </div>

                                    <div className="flex items-start space-x-4">
                                        <Clock className="mt-1 h-6 w-6 text-primary" />
                                        <div>
                                            <h3 className="font-semibold">Business Hours</h3>
                                            <p className="text-muted-foreground">
                                                Monday - Friday: 9:00 AM - 6:00 PM
                                                <br />
                                                Saturday: 10:00 AM - 4:00 PM
                                                <br />
                                                Sunday: Closed
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </Card>

                            <Card className="p-8">
                                <h2 className="mb-6 text-2xl font-bold">Follow Us</h2>
                                <p className="mb-4 text-muted-foreground">
                                    Stay connected with our community and get the latest updates on recipes, events, and culinary tips.
                                </p>
                                <div className="flex space-x-4">
                                    <Button variant="outline" size="sm">
                                        Facebook
                                    </Button>
                                    <Button variant="outline" size="sm">
                                        Twitter
                                    </Button>
                                    <Button variant="outline" size="sm">
                                        Instagram
                                    </Button>
                                    <Button variant="outline" size="sm">
                                        YouTube
                                    </Button>
                                </div>
                            </Card>
                        </div>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
