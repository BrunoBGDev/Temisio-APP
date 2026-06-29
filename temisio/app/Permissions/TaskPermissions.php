<?php

namespace App\Permissions;
use App\Contracts\PermissionGroup;

final class TaskPermissions implements PermissionGroup
{
    public const VIEW = 'tasks.view';
    public const CREATE = 'tasks.create';
    public const UPDATE = 'tasks.update';
    public const DELETE = 'tasks.delete';
    public const RESTORE = 'tasks.restore';
    public const ARCHIVE = 'tasks.archive';
    public const COMPLETE = 'tasks.complete';
    public const REOPEN = 'tasks.reopen';
    public const ASSIGN = 'tasks.assign';
    public const MOVE = 'tasks.move';
    public const DUPLICATE = 'tasks.duplicate';
    public const COMMENT = 'tasks.comment';
    public const ATTACHMENT = 'tasks.attachment';
    public const CHECKLIST = 'tasks.checklist';
    public const TIME_ENTRY = 'tasks.time_entry';
    public const REMINDER = 'tasks.reminder';

    public static function all(): array
    {
        return [
            self::VIEW,
            self::CREATE,
            self::UPDATE,
            self::DELETE,
            self::RESTORE,
            self::ARCHIVE,
            self::COMPLETE,
            self::REOPEN,
            self::ASSIGN,
            self::MOVE,
            self::DUPLICATE,
            self::COMMENT,
            self::ATTACHMENT,
            self::CHECKLIST,
            self::TIME_ENTRY,
            self::REMINDER,
        ];
    }
}
