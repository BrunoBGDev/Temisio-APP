<?php

namespace App\Permissions;
use App\Contracts\PermissionGroup;

final class WorkspacePermissions
{
    public const VIEW = 'workspaces.view';
    public const CREATE = 'workspaces.create';
    public const UPDATE = 'workspaces.update';
    public const DELETE = 'workspaces.delete';
    public const RESTORE = 'workspaces.restore';
    public const ARCHIVE = 'workspaces.archive';
    public const MANAGE_MEMBERS = 'workspaces.manage_members';
    public const MANAGE_SETTINGS = 'workspaces.manage_settings';
    public const MANAGE_ROLES = 'workspaces.manage_roles';
    public const INVITE_USERS = 'workspaces.invite_users';

    public static function all(): array
    {
        return [
            self::VIEW,
            self::CREATE,
            self::UPDATE,
            self::DELETE,
            self::RESTORE,
            self::ARCHIVE,
            self::MANAGE_MEMBERS,
            self::MANAGE_SETTINGS,
            self::MANAGE_ROLES,
            self::INVITE_USERS,
        ];
    }
}
