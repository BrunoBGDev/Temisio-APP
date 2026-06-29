<?php

namespace App\Permissions;
use App\Contracts\PermissionGroup;

final class ProjectPermissions implements PermissionGroup
{
    public const VIEW = 'projects.view';
    public const CREATE = 'projects.create';
    public const UPDATE = 'projects.update';
    public const DELETE = 'projects.delete';
    public const ARCHIVE = 'projects.archive';
    public const RESTORE = 'projects.restore';
    public const FAVORITE = 'projects.favorite';
    public const DUPLICATE = 'projects.duplicate';
    public const EXPORT = 'projects.export';
    public const MANAGE_MEMBERS = 'projects.manage_members';
    public const MANAGE_SETTINGS = 'projects.manage_settings';

    public static function all(): array
    {
        return [
            self::VIEW,
            self::CREATE,
            self::UPDATE,
            self::DELETE,
            self::RESTORE,
            self::ARCHIVE,
            self::FAVORITE,
            self::EXPORT,
            self::DUPLICATE,
            self::MANAGE_MEMBERS,
            self::MANAGE_SETTINGS,
        ];
    }
}
