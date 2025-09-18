// Custom form instance interface
interface FormInstance {
    setFields: (fields: Array<{ name: string; errors: string[] }>) => void;
}

// Custom column type interface
interface ColumnType<T> {
    key?: string;
    fixed?: boolean | 'left' | 'right';
    [key: string]: any;
}

/**
 * Converts Inertia validation errors to Ant Design's setFields format.
 * @param form - Ant Design form instance
 * @param errors - Inertia validation errors
 */
export const setFormErrors = (form: FormInstance, errors: Record<string, string | string[]>) => {
    const formattedErrors = Object.entries(errors).map(([field, messages]) => ({
        name: field,
        errors: Array.isArray(messages) ? messages : [messages], // Ensure it's an array
    }));

    form.setFields(formattedErrors);
};

export const setFormErrorField = (form: FormInstance, key: string, value: string | string[]) => {
    form.setFields([
        {
            name: key,
            errors: Array.isArray(value) ? value : [value],
        },
    ]);
};

export const applyFixedColumns = <T extends object>(columns: ColumnType<T>[], fixedKeysWithDir: string[], screens: any): ColumnType<T>[] => {
    // Example fixedKeysWithDir: ['name:left', 'actions:right']
    const fixedMap = fixedKeysWithDir.reduce(
        (acc: any, keyDir) => {
            const [key, dir = 'left'] = keyDir.split(':'); // default 'left'
            acc[key] = dir;
            return acc;
        },
        {} as Record<string, 'left' | 'right'>,
    );

    return columns.map((col) => {
        const colKey = col.key as string;
        if (colKey && fixedMap[colKey]) {
            return {
                ...col,
                fixed: screens.xs ? false : fixedMap[colKey],
            };
        }
        return {
            ...col,
            fixed: false,
        };
    });
};
