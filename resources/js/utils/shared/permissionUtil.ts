import { PermissionValues } from "@/constants/permissions";
import { CustomMenuItem } from "@/types/navType";

// export const transformPermissions = (
//   permissions: string[]
// ): UserPermissions => {
//   return permissions.reduce((acc, permission) => {
//     const [, entity, action] = permission.split(".")
//     if (!acc[entity]) {
//       acc[entity] = {}
//     }
//     acc[entity][action as any] = true
//     return acc
//   }, {} as UserPermissions)
// }

// export const checkPermission = (
//   permission: string | undefined,
//   permissions: UserPermissions
// ): boolean => {
//   if (!permission) return true // No permission required

//   const [module, action] = permission.split(".")
//   return permissions?.[module]?.[action as Permission] === true
// }

export const checkPermission = (
    guardPermission: PermissionValues | undefined, // /staff.create  /staff.list
    permissions: string[]
): boolean => {
    if (!guardPermission) return true; // No permission required

    return permissions?.includes(guardPermission);
};

export const filterNavList = (
    navList: CustomMenuItem[],
    permissions: any
): CustomMenuItem[] => {
    return navList?.reduce<CustomMenuItem[]>((acc, item) => {
        if (checkPermission(item.permission, permissions)) {
            const newItem: CustomMenuItem = { ...item };
            if (newItem.children) {
                newItem.children = filterNavList(newItem.children, permissions);
            }

            // ? Check the object has children or not
            if (!newItem.children) {
                acc.push(newItem);
            } else if (newItem.children.length > 0) {
                acc.push(newItem);
            }
        }

        return acc;
    }, []);
};
