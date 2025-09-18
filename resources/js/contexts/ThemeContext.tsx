import React, { createContext, useContext, useEffect, useState } from 'react';

// Define the type for the Theme Context
interface ThemeContextType {
    isDarkMode: boolean;
    toggleTheme: () => void;
    isCollapsed: boolean;
    toggleCollapse: () => void;
}

export const primaryColor = '#00c951';
export const layoutBg = '#141414'; // 141414

// Create Theme Context
const ThemeContext = createContext<ThemeContextType | undefined>(undefined);

export const ThemeProvider: React.FC<{ children: React.ReactNode }> = ({ children }) => {
    // Function to detect system dark mode preference
    const getSystemPreference = (): boolean => {
        return window.matchMedia('(prefers-color-scheme: dark)').matches;
    };

    // Load theme from localStorage or use system preference
    const [isDarkMode, setIsDarkMode] = useState<boolean>(() => {
        const storedTheme = localStorage.getItem('theme');
        if (storedTheme) return storedTheme === 'dark';
        return getSystemPreference(); // Default to system preference
    });

    // Load collapsed state from localStorage
    const [isCollapsed, setIsCollapsed] = useState<boolean>(() => {
        const storedCollapseState = localStorage.getItem('isCollapsed');
        return storedCollapseState ? storedCollapseState === 'true' : false;
    });

    // Update localStorage whenever theme or collapse state changes
    useEffect(() => {
        localStorage.setItem('theme', isDarkMode ? 'dark' : 'light');
    }, [isDarkMode]);

    useEffect(() => {
        localStorage.setItem('isCollapsed', isCollapsed ? 'true' : 'false');
    }, [isCollapsed]);

    // Toggle theme function
    const toggleTheme = () => setIsDarkMode((prev) => !prev);

    // Toggle sidebar collapse function
    const toggleCollapse = () => setIsCollapsed((prev) => !prev);

    return <ThemeContext.Provider value={{ isDarkMode, toggleTheme, isCollapsed, toggleCollapse }}>{children}</ThemeContext.Provider>;
};

// Hook to use the Theme Context
export const useTheme = (): ThemeContextType => {
    const context = useContext(ThemeContext);
    if (!context) throw new Error('useTheme must be used within ThemeProvider');
    return context;
};
