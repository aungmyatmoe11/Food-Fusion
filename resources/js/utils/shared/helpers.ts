import { CustomMenuItem } from '@/types/navType';
import dayjs, { Dayjs } from 'dayjs';
import relativeTime from 'dayjs/plugin/relativeTime';
import timezone from 'dayjs/plugin/timezone';
import utc from 'dayjs/plugin/utc';
import { t } from 'i18next';
import _ from 'lodash';

dayjs.extend(utc);
dayjs.extend(timezone);
dayjs.extend(relativeTime);

export const specialCharPattern = /^[a-zA-Z0-9]+$/;
export const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
export const noSpecialCharPattern = /^[a-zA-Z0-9 ]+$/;

export function getSelectedKey(currentPath: string, navItems: CustomMenuItem[]): string {
    // Recursively flatten the menu items to extract all keys

    const flattenedKeys = flattenMenuKeys(navItems);

    // * (OPTION 1) Find the closest matching key for the current path
    const match = flattenedKeys.find((key) => currentPath.startsWith(key));

    // * (OPTION 2) Match path using React Router's `matchPath`
    // const match = flattenedKeys.find((key) =>
    //   matchPath(currentPath, { path: key, exact: false })
    // )

    return match || ''; // Return matching key or empty string if no match
}

function flattenMenuKeys(items: CustomMenuItem[]): string[] {
    return items.reduce<string[]>((keys, item) => {
        if (item.children) {
            // Recursively flatten child keys
            return keys.concat(item.key, flattenMenuKeys(item.children));
        }
        return keys.concat(item.key);
    }, []);
}

export const dynamicOptionFilter = (input: string, option: any, keys: string[]): boolean => {
    return keys.some((key) => {
        const value = option[key] ?? '';
        return value.toLowerCase().includes(input.toLowerCase());
    });
};

type NestedValue = string | number | boolean | null | undefined | object | Array<any>;
type NestedObject = { [key: string]: NestedValue };

export function cleanObject<T extends NestedObject | Array<any>>(data: T): T {
    if (Array.isArray(data)) {
        // Clean each item in the array and filter out invalid items
        return data
            .map(cleanObject)
            .filter(
                (item) => !(item === null || item === undefined || JSON.stringify(item) === '{}' || (Array.isArray(item) && item.length === 0)),
            ) as T;
    } else if (typeof data === 'object' && data !== null) {
        // Clean each property in the object
        const cleanedObject: NestedObject = {};
        for (const [key, value] of Object.entries(data)) {
            const cleanedValue = cleanObject(value); // Recursively clean nested values
            if (
                cleanedValue !== null &&
                cleanedValue !== undefined &&
                cleanedValue !== '' &&
                JSON.stringify(cleanedValue) !== '{}' &&
                !(Array.isArray(cleanedValue) && cleanedValue.length === 0)
            ) {
                cleanedObject[key] = cleanedValue;
            }
        }
        return cleanedObject as T;
    }
    // For primitive values, return as is
    return data;
}

export const ucFirst = (string: string): string => {
    return string?.charAt(0).toUpperCase() + string?.slice(1);
};

export function capitalizeWords(str: string): string {
    return str.replace(/\b[a-z]/g, (char) => char.toUpperCase());
}

export const isEmptyObject = (obj: Record<string, unknown>): boolean => {
    if (!obj) return true;

    return Object.keys(obj).length === 0;
};

export function isAllKeysNonEmpty(obj: Record<string, any>): boolean {
    // Iterate over each key in the object and check if the value is empty
    return Object.values(obj).every((value) => !_.isEmpty(value));
}

export function isExistKeyEmpty(obj: Record<string, any>): boolean {
    // Check if any value in the object is empty
    return Object.values(obj).some((value) => _.isEmpty(value));
}

export function isAllKeysEmpty(obj: Record<string, any>): boolean {
    // Check if all values in the object are empty
    return Object.values(obj).every((value) => _.isEmpty(value));
}

export function areAllKeysEmpty(obj: Record<string, any>): boolean {
    if (!obj) return true;

    const result = Object.values(obj).every((value) => {
        // Check if the value is empty after trimming the string, or if it's an empty array, object, or null/undefined
        if (typeof value === 'string') {
            return value.trim() === ''; // Empty string after trim is considered empty
        }
        // Check if the value is an empty array, empty object, null, or undefined
        // return (
        //     value === null ||
        //     value === undefined ||
        //     (Array.isArray(value) && value.length === 0) ||
        //     (typeof value === "object" && Object.keys(value).length === 0)
        // );

        return _.isNil(value);
    });

    return result;
}

export function areAllKeysEmptyOrFull(obj: Record<string, any>): boolean {
    if (!obj || Object.keys(obj).length === 0) return true; // If obj is null/undefined/empty, return true

    const values = Object.values(obj);
    const allEmpty = values.every((value) => _.isNil(value) || value === ''); // Check if all values are empty
    const allFilled = values.every((value) => !_.isNil(value) && value !== ''); // Check if all values are filled

    return allEmpty || allFilled; // Return true if either all are empty or all are filled
}

export function isEmpty(value: any) {
    return _.isEmpty(value);
}
export function isNil(value: any) {
    return _.isNil(value);
}

export function isNilOrEmptyString(value: any) {
    return isNil(value) || value === '';
}

type FileType = File;
export const getBase64 = (file: FileType): Promise<string> =>
    new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onload = () => resolve(reader.result as string);
        reader.onerror = (error) => reject(error);
    });

export const cleanedBase64 = (base64File: string | undefined) => base64File?.replace(/^data:application\/pdf;base64,/, '');

export const getFileTypeFromBase64 = (base64String: string) => {
    // Check if the base64 string is in a valid format with MIME type
    const match = base64String.match(/^data:(image\/\w+|application\/pdf);base64,/);

    if (!match) {
        return null; // Not a valid base64 string
    }

    const mimeType = match[1];

    if (mimeType.startsWith('image/')) {
        return 'image'; // It's an image
    } else if (mimeType === 'application/pdf') {
        return 'pdf'; // It's a PDF
    }

    return null; // Unknown file type
};

export function generatePerPageRange(total: number = 0, maxCount: number = 50) {
    // Determine the max value based on the input
    const max = Math.min(Math.ceil(total / 10) * 10, maxCount);

    // Generate the range array
    const range = [];
    for (let i = 10; i <= max; i += 10) {
        range.push(i);
    }

    return range;
}

export const joinAddress = (data?: { address: string | null; city: string | null; country: string | null }) => {
    return [data?.address, data?.city, data?.country].filter(Boolean)?.join(', ') ?? '-';
};

export const joinLanguage = (languages: string[] | null | undefined) => {
    return languages?.map((lang) => t(lang))?.join(', ') ?? '-';
};

export function clearDisplayMoney(value: string | number): string {
    if (typeof value === 'number') {
        return value.toLocaleString();
    }

    if (typeof value === 'string') {
        // Remove currency symbols, commas, and extra spaces
        const cleanedValue = value.replace(/[^0-9.]/g, '').trim();

        // Convert to number
        const numericValue = parseFloat(cleanedValue);

        // Ensure it's a valid number, otherwise return "0"
        return isNaN(numericValue) ? '0' : numericValue.toLocaleString();
    }

    return '0';
}

export function capitalizeWordsWithSeparator(str: string, separator: string = ' '): string {
    if (str === '') {
        return separator;
    }

    // Split the string by spaces, capitalize each word, and join them with the separator
    return str
        .split(' ')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(separator);
}

/**
 * Converts a DayJS object to a UTC timestamp in ISO string format.
//  * @param dayjsObj - The DayJS object to be converted.
 * @param {Date} localDate - The local date to convert.
 * @returns {string} - UTC timestamp as an ISO string.
 */
export const convertToUtcTimestamp = (localDate: Date): string => {
    // Convert to UTC by calling toISOString() which gives us the UTC representation of the time
    return localDate.toISOString();
};

/**
 * Converts a Date object to a Unix UTC timestamp (in seconds).
 * @param localDate - The Date object to be converted.
 * @returns {number} - Unix timestamp in seconds.
 */
export const convertToUnixUtcTimestamp = (localDate: Date): number => {
    // Convert the local Date object to UTC and return the Unix timestamp in seconds
    return Math.floor(localDate.getTime() / 1000); // Convert milliseconds to seconds
};

export const getLocalDateFromISOString = (utcIsoString: string): Dayjs => {
    const utcDate = dayjs.utc(utcIsoString); // Force UTC parsing

    return utcDate.local();
};

/**
 * Get the start and end of a day in UTC from a given date
 * @param {string dayjs.Dayjs} date - The input date (e.g., "2025-03-18", Date object, or Day.js instance)
 * @returns {{ startOfDayUTC: string, endOfDayUTC: string }} - ISO 8601 strings for start and end in UTC
 */
export const getDayRangeInUTC = (date: dayjs.Dayjs) => {
    // Parse the input date in the local timezone
    const localDate = dayjs(date).local();

    // Calculate start of day (00:00:00) and end of day (23:59:59) in local time, then convert to UTC
    const startOfDayUTC = localDate.startOf('day').utc();
    const endOfDayUTC = localDate.endOf('day').utc();

    // Return as ISO 8601 strings
    return {
        startOfDayUTC: startOfDayUTC.toISOString(), // e.g., "2025-03-17T00:00:00.000Z"
        endOfDayUTC: endOfDayUTC.toISOString(), // e.g., "2025-03-17T23:59:59.999Z"
    };
};

export const getTimezone = () => {
    return Intl.DateTimeFormat().resolvedOptions().timeZone;
};

export const myanmarNumbers: Record<string, string> = {
    '0': '၀',
    '1': '၁',
    '2': '၂',
    '3': '၃',
    '4': '၄',
    '5': '၅',
    '6': '၆',
    '7': '၇',
    '8': '၈',
    '9': '၉',
    ',': ',',
    '.': '.',
};

export const formatCurrency = (value: number | string, currentLang: string = 'en') => {
    const num = Number(value);
    if (isNaN(num)) return '';

    const [intPart, decimalPart] = num.toString().split('.');

    // Format integer with 3-digit comma separation
    const formattedInt = Number(intPart).toLocaleString('en-US');
    const formatted = decimalPart ? `${formattedInt}.${decimalPart}` : formattedInt;

    // const currentLang = useSelector((state: RootState) => state.language.lang);
    // const currentLang = 'en';

    if (currentLang === 'mm') {
        // Replace with Myanmar numerals
        return formatted
            .split('')
            .map((char) => myanmarNumbers[char] ?? char)
            .join('');
    }

    return formatted;
};

export const formatMyanmarNumber = (value: number | string) => {
    return value
        .toString()
        .split('')
        .map((char) => myanmarNumbers[char] ?? char)
        .join('');
};

export const getRandomUUID = () => {
    return crypto.randomUUID();
};

export function doDownload(url: string, fileName: string) {
    const a = document.createElement('a');
    a.download = fileName;
    a.href = url;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
}

export const formFormatCurrency = (value: number | string) => {
    return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
};

export const formParseCurrency = (value: number | string) => {
    return value.toString().replace(/,/g, '');
};
