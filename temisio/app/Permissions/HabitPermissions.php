<?php

namespace App\Permissions;
use App\Contracts\PermissionGroup;

final class HabitPermissions implements PermissionGroup
{
    public const VIEW = 'habits.view';
    public const CREATE = 'habits.create';
    public const UPDATE = 'habits.update';
    public const DELETE = 'habits.delete';
    public const COMPLETE = 'habits.complete';
    public const ARCHIVE = 'habits.archive';
    public const LOG = 'habits.log';
    public const REMINDER = 'habits.reminder';

    public static function all(): array
    {
        return [
            self::VIEW,
            self::CREATE,
            self::UPDATE,
            self::DELETE,
            self::COMPLETE,
            self::ARCHIVE,
            self::LOG,
            self::REMINDER,
        ];
    }
}
