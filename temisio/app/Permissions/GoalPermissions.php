<?php

namespace App\Permissions;
use App\Contracts\PermissionGroup;

final class GoalPermissions implements PermissionGroup
{
    public const VIEW = 'goals.view';
    public const CREATE = 'goals.create';
    public const UPDATE = 'goals.update';
    public const DELETE = 'goals.delete';
    public const COMPLETE = 'goals.complete';
    public const REOPEN = 'goals.reopen';
    public const ARCHIVE = 'goals.archive';
    public const PROGRESS = 'goals.progress';

    public static function all(): array
    {
        return [
            self::VIEW,
            self::CREATE,
            self::UPDATE,
            self::DELETE,
            self::COMPLETE,
            self::ARCHIVE,
            self::REOPEN,
            self::PROGRESS,
        ];
    }
}
