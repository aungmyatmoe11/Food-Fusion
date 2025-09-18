// import permissionsJson from "../jsons/permissions.json";

// Convert JSON data to the required format
// const convertJsonToPermissions = () => {
//     const result: Record<string, Record<string, string>> = {};

//     Object.entries(permissionsJson).forEach(([category, actions]) => {
//         result[category.toUpperCase()] = {};

//         actions.forEach((action) => {
//             const key = action.toUpperCase();
//             const value = `${category.toLowerCase()}.${action}`;
//             result[category.toUpperCase()][key] = value;
//         });
//     });

//     return result;
// };

// export const PERMISSIONS = convertJsonToPermissions();
export const PERMISSIONS = {
    DOCTOR: {
        VIEW: 'doctor.view',
        CREATE: 'doctor.create',
        EDIT: 'doctor.edit',
        // DELETE: "doctor.delete",
        ACTIONS: 'doctor.actions',
    },
    APPOINTMENT: {
        VIEW: 'appointment.view',
        CREATE: 'appointment.create',
        EDIT: 'appointment.edit',
        // DELETE: "appointment.delete",
    },
    PATIENT: {
        VIEW: 'patient.view',
        CREATE: 'patient.create',
        EDIT: 'patient.edit',
        // DELETE: "patient.delete",
    },
    SCHEDULE: {
        DOCTOR_VIEW: 'schedule.doctor_view',
        PATIENT_VIEW: 'schedule.patient_view',
    },
    PAYMENT_PROVIDER: {
        VIEW: 'payment_provider.view',
        CREATE: 'payment_provider.create',
        EDIT: 'payment_provider.edit',
        DELETE: 'payment_provider.delete',
        ACTIONS: 'payment_provider.actions',
    },
    ROLE_AND_PERMISSION: {
        VIEW: 'role_and_permission.view',
        CREATE: 'role_and_permission.create',
        EDIT: 'role_and_permission.edit',
        // DELETE: "role_and_permission.delete",
    },
    CHAT: {
        VIEW: 'chat.view',
        SEND_MESSAGE: 'chat.send_message',
    },
    EMPLOYEE: {
        VIEW: 'employee.view',
        CREATE: 'employee.create',
        EDIT: 'employee.edit',
        DELETE: 'employee.delete',
        ACTIONS: 'employee.actions',
    },
};

type PermissionKeys = typeof PERMISSIONS;
export type PermissionValues = {
    [K in keyof PermissionKeys]: PermissionKeys[K] extends Record<string, string> ? PermissionKeys[K][keyof PermissionKeys[K]] : never;
}[keyof PermissionKeys];
