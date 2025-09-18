import AppLayout from '@/layout/AppLayout';
import { Head } from '@inertiajs/react';

export default function PrivacyPage() {
    return (
        <AppLayout title="Privacy Policy - FoodFusion">
            <Head title="Privacy Policy - FoodFusion" />

            <div className="min-h-screen py-16">
                <div className="container">
                    <div className="mx-auto max-w-4xl">
                        <div className="mb-12 text-center">
                            <h1 className="mb-6 text-4xl font-bold md:text-5xl">Privacy Policy</h1>
                            <p className="text-xl leading-relaxed text-muted-foreground">
                                Your privacy is important to us. This policy explains how we collect, use, and protect your information.
                            </p>
                            <p className="mt-4 text-sm text-muted-foreground">Last updated: {new Date().toLocaleDateString()}</p>
                        </div>

                        <div className="prose prose-lg max-w-none">
                            <h2>Information We Collect</h2>
                            <p>
                                We collect information you provide directly to us, such as when you create an account, submit a recipe, or contact us
                                for support.
                            </p>
                            <ul>
                                <li>Account information (name, email address)</li>
                                <li>Recipe submissions and content</li>
                                <li>Communication preferences</li>
                                <li>Usage data and analytics</li>
                            </ul>

                            <h2>How We Use Your Information</h2>
                            <p>We use the information we collect to:</p>
                            <ul>
                                <li>Provide and improve our services</li>
                                <li>Communicate with you about your account</li>
                                <li>Send you updates and newsletters (with your consent)</li>
                                <li>Analyze usage patterns to enhance user experience</li>
                                <li>Ensure platform security and prevent abuse</li>
                            </ul>

                            <h2>Information Sharing</h2>
                            <p>
                                We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except
                                as described in this policy.
                            </p>

                            <h2>Data Security</h2>
                            <p>
                                We implement appropriate security measures to protect your personal information against unauthorized access,
                                alteration, disclosure, or destruction.
                            </p>

                            <h2>Your Rights</h2>
                            <p>You have the right to:</p>
                            <ul>
                                <li>Access your personal information</li>
                                <li>Correct inaccurate data</li>
                                <li>Delete your account and data</li>
                                <li>Opt out of marketing communications</li>
                                <li>Data portability</li>
                            </ul>

                            <h2>Cookies and Tracking</h2>
                            <p>
                                We use cookies and similar technologies to enhance your experience, analyze usage, and provide personalized content.
                                You can control cookie settings through your browser.
                            </p>

                            <h2>Contact Us</h2>
                            <p>If you have any questions about this Privacy Policy, please contact us at:</p>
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
