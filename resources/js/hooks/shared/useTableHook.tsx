import { SortBy } from '@/enums/shared/table';
import { debounce } from 'lodash';
import { useCallback, useState } from 'react';

// Generic hook for managing table data
type PaginationInfo = {
    page?: number;
    per_page?: number;
    total?: number;
    [key: string]: any;
};

// Custom pagination config interface
interface PaginationConfig {
    current?: number;
    pageSize?: number;
    total?: number;
}

// Custom sorter result interface
interface SorterResult<T> {
    columnKey?: string;
    order?: 'ascend' | 'descend';
    column?: any;
}

// Custom filter value type
type FilterValue = string | number | boolean | null;

export function useTableHook<TParams extends PaginationInfo, TData>(initialParams: TParams) {
    const [tableParams, setTableParams] = useState<TParams>(initialParams);

    // Function to handle table changes like pagination and sorting
    const handleTableChange = (
        pagination: PaginationConfig,
        _: Record<string, FilterValue | null>,
        sorter: SorterResult<any> | SorterResult<any>[],
        __: any,
    ) => {
        const sortBy = generateSorter(sorter);

        // Update the URL
        // navigate({ search: newQueryParams.toString() })

        setTableParams((prev) => ({
            ...prev,
            page: pagination.current,
            per_page: pagination.pageSize,
            sort_by: sortBy,
        }));
    };

    // Debounced search handler
    const handleSearch = useCallback(
        debounce((searchValue: string, searchKey: string = 'search_text', milliseconds = 1000) => {
            setTableParams((prev) => ({
                ...prev,
                page: 1,
                [searchKey]: searchValue,
            }));
        }, 500),
        [],
    );

    const handleFilter = (payload: any) => {
        setTableParams((prev) => ({
            ...prev,
            ...payload,
            page: 1,
            // pagination_info: {
            //     ...prev?.pagination_info,
            //     page: 1,
            // },
        }));
    };

    const handleClearFilter = (payload: any) => {
        setTableParams((prev) => ({
            ...payload,
            page: 1,
            // pagination_info: {
            //     ...prev?.pagination_info,
            //     page: 1,
            // },
        }));
    };

    return {
        tableParams,
        setTableParams,
        handleTableChange,
        handleSearch,
        handleFilter,
        handleClearFilter,
    };
}

// Helper function to generate sorting params
const generateSorter = (sorter: SorterResult<RecordType> | SorterResult<RecordType>[]): SortByType[] => {
    if (Array.isArray(sorter)) {
        // Multiple sorters are not handled here
        return sorter.map((sort) => ({
            field: sort.columnKey as string, // Use columnKey as field
            order_type: sort.order === 'ascend' ? SortBy.ASC : SortBy.DESC, // 0 for ascend, 1 for descend
        }));
    }

    // Ensure columnKey is treated as a string
    const columnKey = sorter.columnKey as string;

    if (sorter.column && columnKey) {
        return [
            {
                field: columnKey, // columnKey is now safely cast to string
                order_type: determineSortOrder(sorter.order), // Ensure order is handled correctly
            },
        ];
    }
    return [];
};

// Helper to determine sorting order
const determineSortOrder = (orderType?: SortOrder | undefined): SortBy | undefined => {
    switch (orderType) {
        case 'ascend':
            return SortBy.ASC;
        case 'descend':
            return SortBy.DESC;
        default:
            return undefined;
    }
};

type SortByType = {
    field: string; // Ensure this is a string
    order_type: SortBy | undefined;
};
type RecordType = {};
