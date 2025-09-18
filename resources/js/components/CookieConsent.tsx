import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import React, { useEffect, useState } from 'react';

export const CookieConsent: React.FC = () => {
    const [showConsent, setShowConsent] = useState(false);

    useEffect(() => {
        // Check if user has already given consent
        const hasConsent = localStorage.getItem('cookieConsent');
        if (!hasConsent) {
            setShowConsent(true);
        }
    }, []);

    const handleAccept = () => {
        localStorage.setItem('cookieConsent', 'accepted');
        setShowConsent(false);
    };

    const handleDecline = () => {
        localStorage.setItem('cookieConsent', 'declined');
        setShowConsent(false);
    };

    if (!showConsent) return null;

    return (
        <div className="fixed bottom-4 left-4 right-4 z-50 md:left-auto md:right-4 md:max-w-md">
            <Card className="p-4 shadow-lg">
                <div className="space-y-3">
                    <h3 className="text-sm font-semibold">Cookie Consent</h3>
                    <p className="text-xs text-muted-foreground">
                        We use cookies to enhance your experience and analyze our traffic. By continuing to use our site, you consent to our use of
                        cookies.
                    </p>
                    <div className="flex gap-2">
                        <Button size="sm" onClick={handleAccept} className="flex-1">
                            Accept
                        </Button>
                        <Button size="sm" variant="outline" onClick={handleDecline} className="flex-1">
                            Decline
                        </Button>
                    </div>
                </div>
            </Card>
        </div>
    );
};
