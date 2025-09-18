import { CustomMenuItem } from '@/types/navType';
import { DashboardOutlined, FileTextOutlined, ShoppingCartOutlined, ShoppingOutlined, TagsOutlined } from '@ant-design/icons';
import { Waypoints } from 'lucide-react';
import { useTranslation } from 'react-i18next';

export const useNavItems = (): CustomMenuItem[] => {
    const { t } = useTranslation();

    return [
        {
            key: '/admin/dashboard',
            icon: <DashboardOutlined />,
            label: t('dashboard'),
        },
        {
            key: '/admin/categories',
            icon: <Waypoints size={18} />,
            label: t('categories'),
        },
        {
            key: '/admin/products',
            icon: <ShoppingOutlined />,
            label: t('products'),
        },
        {
            key: '/admin/variant-types',
            icon: <TagsOutlined />,
            label: 'Variant Types',
        },
        {
            key: '/admin/orders/create',
            icon: <ShoppingCartOutlined />,
            label: 'POS Order Create',
        },
        {
            key: '/admin/orders',
            icon: <FileTextOutlined />,
            label: 'Orders',
        },
        {
            key: '/admin/shop-info/edit',
            icon: <FileTextOutlined />,
            label: 'Shop Info',
        },
    ];
};

// const TooltipLabel = ({ label }: { label: string }) => {
//     return (
//         <Tooltip placement="right" title={label}>
//             {label}
//         </Tooltip>
//     );
// };
