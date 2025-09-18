import '@inertiajs/core';
import type { Config } from 'ziggy-js';

// export interface BreadcrumbItem {
//     title: string;
//     href: string;
// }

// export interface NavGroup {
//     title: string;
//     items: NavItem[];
// }

// export interface NavItem {
//     title: string;
//     href: string;
//     icon?: LucideIcon | null;
//     isActive?: boolean;
// }

export interface SharedData {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    ziggy: Config & { location: string };
    sidebarOpen: boolean;
    [key: string]: unknown;
}

export interface User {
    id: number;
    name: string;
    email: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
    [key: string]: unknown; // This allows for additional properties...
}

// declare module '@inertiajs/core' {
//     interface PageProps {
//         flash?: {
//             success?: string;
//             error?: string;
//         };
//     }
// }

export type PageProps<T extends Record<string, unknown> = Record<string, unknown>> = T & {
    auth?: {
        user: User;
    };
    notifications?: any;
    unreadCount?: number;
    ziggy?: Config & { location: string };
    flash?: any;
};
