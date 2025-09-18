import React, { useState, useEffect } from 'react';
import { ChevronLeft, ChevronRight } from 'lucide-react';
import { Button } from './button';

interface CarouselProps {
    children: React.ReactNode[];
    autoPlay?: boolean;
    autoPlayInterval?: number;
    showDots?: boolean;
    showArrows?: boolean;
    className?: string;
}

export const Carousel: React.FC<CarouselProps> = ({
    children,
    autoPlay = true,
    autoPlayInterval = 5000,
    showDots = true,
    showArrows = true,
    className = '',
}) => {
    const [currentIndex, setCurrentIndex] = useState(0);
    const [isTransitioning, setIsTransitioning] = useState(false);

    const goToSlide = (index: number) => {
        if (isTransitioning) return;
        setIsTransitioning(true);
        setCurrentIndex(index);
        setTimeout(() => setIsTransitioning(false), 300);
    };

    const goToPrevious = () => {
        const newIndex = currentIndex === 0 ? children.length - 1 : currentIndex - 1;
        goToSlide(newIndex);
    };

    const goToNext = () => {
        const newIndex = currentIndex === children.length - 1 ? 0 : currentIndex + 1;
        goToSlide(newIndex);
    };

    useEffect(() => {
        if (!autoPlay) return;

        const interval = setInterval(() => {
            goToNext();
        }, autoPlayInterval);

        return () => clearInterval(interval);
    }, [currentIndex, autoPlay, autoPlayInterval]);

    if (!children || children.length === 0) {
        return null;
    }

    return (
        <div className={`relative overflow-hidden ${className}`}>
            <div className="relative h-full">
                <div
                    className="flex transition-transform duration-300 ease-in-out"
                    style={{
                        transform: `translateX(-${currentIndex * 100}%)`,
                    }}
                >
                    {children.map((child, index) => (
                        <div key={index} className="w-full flex-shrink-0">
                            {child}
                        </div>
                    ))}
                </div>
            </div>

            {/* Navigation Arrows */}
            {showArrows && children.length > 1 && (
                <>
                    <Button
                        variant="outline"
                        size="sm"
                        className="absolute left-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white shadow-lg"
                        onClick={goToPrevious}
                        disabled={isTransitioning}
                    >
                        <ChevronLeft className="h-4 w-4" />
                    </Button>
                    <Button
                        variant="outline"
                        size="sm"
                        className="absolute right-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white shadow-lg"
                        onClick={goToNext}
                        disabled={isTransitioning}
                    >
                        <ChevronRight className="h-4 w-4" />
                    </Button>
                </>
            )}

            {/* Dots Indicator */}
            {showDots && children.length > 1 && (
                <div className="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2">
                    {children.map((_, index) => (
                        <button
                            key={index}
                            className={`h-2 w-2 rounded-full transition-all duration-300 ${
                                index === currentIndex
                                    ? 'bg-primary scale-125'
                                    : 'bg-white/50 hover:bg-white/70'
                            }`}
                            onClick={() => goToSlide(index)}
                        />
                    ))}
                </div>
            )}
        </div>
    );
};

// Carousel Item Component
interface CarouselItemProps {
    children: React.ReactNode;
    className?: string;
}

export const CarouselItem: React.FC<CarouselItemProps> = ({ children, className = '' }) => {
    return <div className={`h-full ${className}`}>{children}</div>;
};
