export type CustomMenuItem = {
    key: string;
    icon?: React.ReactNode;
    label: React.ReactNode;
    permission?: string;
    children?: CustomMenuItem[];
};

export type MenuItem = {
    key: string;
    icon?: React.ReactNode;
    label: React.ReactNode;
    children?: MenuItem[];
    [key: string]: any;
};
