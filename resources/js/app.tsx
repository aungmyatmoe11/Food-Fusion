import '../css/app.css';
import './bootstrap';

import { queryClient } from '@/constants/config';
import i18n from '@/locales/i18n';
import { createInertiaApp } from '@inertiajs/react';
import { QueryClientProvider } from '@tanstack/react-query';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createRoot, hydrateRoot } from 'react-dom/client';
import { I18nextProvider } from 'react-i18next';
import { Provider } from 'react-redux';
import { ThemeProvider } from './contexts/ThemeContext';
import { store } from './store';

import dayjs from 'dayjs';
import relativeTime from 'dayjs/plugin/relativeTime';
import timezone from 'dayjs/plugin/timezone';
import utc from 'dayjs/plugin/utc';

dayjs.extend(utc);
dayjs.extend(timezone);
dayjs.extend(relativeTime);

// Environment variable
const appName = import.meta.env.VITE_APP_NAME;

// Inertia app setup
createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) => resolvePageComponent(`./pages/${name}.tsx`, import.meta.glob('./pages/**/*.tsx')),
    setup({ el, App, props }) {
        // Check if SSR (Server Side Rendering) is active
        if (import.meta.env.SSR) {
            hydrateRoot(
                el,
                <AppWrapper>
                    <App {...props} />
                </AppWrapper>,
            );
            return;
        }

        // Client side rendering
        createRoot(el).render(
            <AppWrapper>
                <App {...props} />
            </AppWrapper>,
        );
    },
    progress: {
        color: '#ce5252',
    },
});

// App wrapper for consistent layout and context providers
const AppWrapper = ({ children }: { children: React.ReactNode }) => (
    <QueryClientProvider client={queryClient}>
        <Provider store={store}>
            <ThemeProvider>
                <I18nextProvider i18n={i18n}>{children}</I18nextProvider>
            </ThemeProvider>
        </Provider>
    </QueryClientProvider>
);
