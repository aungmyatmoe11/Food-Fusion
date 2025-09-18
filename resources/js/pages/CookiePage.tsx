import AppLayout from '@/layout/AppLayout';
import { Head } from '@inertiajs/react';

export default function CookiePage() {
    return (
        <AppLayout title="Cookie Policy - FoodFusion">
            <Head title="Cookie Policy - FoodFusion" />

            <div className="min-h-screen py-16">
                <div className="container">
                    <div className="mx-auto max-w-4xl">
                        <div className="mb-12 text-center">
                            <h1 className="mb-6 text-4xl font-bold md:text-5xl">Cookie Policy</h1>
                            <p className="text-xl leading-relaxed text-muted-foreground">
                                Learn about how we use cookies and similar technologies to enhance your experience on FoodFusion.
                            </p>
                            <p className="mt-4 text-sm text-muted-foreground">Last updated: {new Date().toLocaleDateString()}</p>
                        </div>

                        <div className="prose prose-lg max-w-none">
                            <h2>What Are Cookies?</h2>
                            <p>
                                Cookies are small text files that are stored on your device when you visit our website. They help us provide you with
                                a better experience by remembering your preferences and understanding how you use our site.
                            </p>

                            <h2>Types of Cookies We Use</h2>

                            <h3>Essential Cookies</h3>
                            <p>
                                These cookies are necessary for the website to function properly. They enable basic functions like page navigation,
                                access to secure areas, and remembering your login status.
                            </p>

                            <h3>Performance Cookies</h3>
                            <p>
                                These cookies collect information about how you use our website, such as which pages you visit most often. This helps
                                us improve our website's performance and user experience.
                            </p>

                            <h3>Functional Cookies</h3>
                            <p>
                                These cookies enable enhanced functionality and personalization, such as remembering your language preferences and
                                customizing content for you.
                            </p>

                            <h3>Marketing Cookies</h3>
                            <p>
                                These cookies are used to deliver advertisements that are relevant to you and your interests. They also help us
                                measure the effectiveness of our advertising campaigns.
                            </p>

                            <h2>Managing Your Cookie Preferences</h2>
                            <p>You can control and manage cookies in several ways:</p>
                            <ul>
                                <li>Use our cookie consent banner when you first visit our site</li>
                                <li>Adjust your browser settings to block or delete cookies</li>
                                <li>Use browser extensions that manage cookies</li>
                                <li>Opt out of specific cookie categories through our settings</li>
                            </ul>

                            <h2>Third-Party Cookies</h2>
                            <p>Some cookies on our site are set by third-party services that appear on our pages. These may include:</p>
                            <ul>
                                <li>Analytics services (Google Analytics)</li>
                                <li>Social media platforms</li>
                                <li>Advertising networks</li>
                                <li>Content delivery networks</li>
                            </ul>

                            <h2>Impact of Disabling Cookies</h2>
                            <p>If you choose to disable cookies, some features of our website may not function properly. You may not be able to:</p>
                            <ul>
                                <li>Stay logged in to your account</li>
                                <li>Save your preferences</li>
                                <li>Access personalized content</li>
                                <li>Use certain interactive features</li>
                            </ul>

                            <h2>Updates to This Policy</h2>
                            <p>
                                We may update this Cookie Policy from time to time. We will notify you of any changes by posting the new policy on
                                this page and updating the "Last updated" date.
                            </p>

                            <h2>Contact Us</h2>
                            <p>If you have any questions about our use of cookies, please contact us at:</p>
                            <p>
                                Email: privacy@foodfusion.com
                                <br />
                                Address: 123 Culinary Street, Food City, FC 12345
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
