import { useTableHook } from '@/hooks/shared/useTableHook';
import { createContext, FC, ReactNode, useContext } from 'react';

// Define types for the context and the provider props
interface TableProviderProps {
    children: ReactNode;
}

export interface TableParams {
    page?: number;
    per_page?: number;
    total?: number;
    sort_by?: any[];
    [key: string]: any;
}

interface TableContextType {
    tableParams: any;
    handleClearFilter: (filter: any) => void;
    handleFilter: (filter: any) => void;
    handleTableChange: (pagination: any, filters: Record<string, any>, sorter: any, currentData: any) => void;
    handleSearch: (searchText: string, searchKey?: string, milliseconds?: number) => void;
    setTableParams: (params: any) => void;
}

// Create the context with default undefined (will be handled later)
const TableContext = createContext<TableContextType | undefined>(undefined);

// Custom Hook for accessing context
export const useTableContext = (): TableContextType => {
    const context = useContext(TableContext);
    if (!context) {
        throw new Error('useTableContext must be used within a TableProvider');
    }
    return context;
};

export const TableProvider: FC<TableProviderProps> = ({ children }) => {
    const initialTableParams: TableParams = {
        // page: 1,
        // per_page: 15,
        // total: 0,
        // sort_by: [],
    };

    const tableParamsData = useTableHook(initialTableParams);

    return <TableContext.Provider value={tableParamsData}>{children}</TableContext.Provider>;
};
