import { UploadFileType } from '@/enums/shared/uploadFileType';
import { JSX } from 'react';

// Custom form rule interface
interface Rule {
    required?: boolean;
    message?: string;
    pattern?: RegExp;
    min?: number;
    max?: number;
    validator?: (rule: any, value: any) => Promise<void>;
}

// Custom form item layout interface
interface FormItemLayout {
    labelCol?: any;
    wrapperCol?: any;
}

// file: src/types/formTypes.ts
export enum IFormType {
    INPUT = 'input',
    PASSWORD = 'password',
    NUMBER = 'number',
    DATE = 'date',
    TIME = 'time',
    TIME_RANGE = 'time_range',
    UPLOAD_FILE = 'upload_image',
    UPLOAD_DOCUMENT = 'upload_document',
    RADIO = 'radio',
    SEGMENTED = 'segmented',
    SELECT = 'select',
    SEARCH = 'search',
    CHECKBOX = 'checkbox',
    NOT_APPLICABLE = 'not_applicable',
    TEXTAREA = 'textarea',
    TREE_SELECT = 'tree_select',
}

export interface IFormOption {
    label: string | number | JSX.Element;
    value: any;
    level?: number;
}

export type IFormOptions = IFormOption[];

export type IFormField = {
    type?: IFormType;
    name: string;
    label?: string | JSX.Element;
    tooltipLabel?: string;
    required?: boolean;
    placeholder?: string;
    tooltip?: string;
    help?: string;
    rules?: Rule[];
    rule?: Rule[];
    options?: IFormOptions;
    treeOptions?: {
        title: string | number | JSX.Element;
        value: any;
        key?: string;
        children?: any[];
        [key: string]: any;
    }[];
    validationTrigger?: string | false | string[] | undefined;
    layout?: FormItemLayout;
    className?: string;
    valuePropName?: string;
    uploadAttributes?: any;
    validation?: any;
    // mode?: "tags" | "multiple";
    mode?: string;
    search?: boolean;
    treeLine?: boolean;
    format?: string;
    hidden?: boolean;
    maxSize?: number;
    filterOption?: (input: string, option: any) => void;
    dragger?: boolean | false;
};

export type IFormFields = {
    [key: string]: IFormField;
};

export type IFormFieldGroup = IFormField[];

export interface IUploadFile {
    id: string;
    name: string;
    type?: UploadFileType;
    path: string;
}

export enum IUploadTypeEnum {
    IMAGE = 'image',
    DOCUMENT = 'document',
}

export enum IFormSubmitTypeEnum {
    SUBMIT = 'submit',
    APPROVAL = 'approval',
}
