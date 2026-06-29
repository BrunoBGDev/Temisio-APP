<?php

namespace App\Permissions;
use App\Contracts\PermissionGroup;

final class EventPermissions implements PermissionGroup
{
    public const VIEW = 'events.view';
    public const CREATE = 'events.create';
    public const UPDATE = 'events.update';
    public const DELETE = 'events.delete';
    public const RESTORE = 'events.restore';
    public const ARCHIVE = 'events.archive';
    public const ATTEND = 'events.attend';
    public const INVITE = 'events.invite';
    public const REMINDER = 'events.reminder';

    public static function all(): array
    {
        return [
            self::VIEW,
            self::CREATE,
            self::UPDATE,
            self::DELETE,
            self::ARCHIVE,
            self::RESTORE,
            self::ATTEND,
            self::INVITE,
            self::REMINDER,
        ];
    }
}
