<?php

namespace App\Enums\Workspace;

enum WorkspaceRoleEnum: string
{
    use InteractsWithEnum;

    case Owner = 'owner';
    case Admin = 'admin';
    case Member = 'member';
    case Viewer = 'viewer';

    public function label(): string
    {
        return match ($this) {
            self::Owner => 'Owner',
            self::Admin => 'Administrator',
            self::Member => 'Member',
            self::Viewer => 'Viewer',
        };
    }

    public function level(): int
    {
        return match ($this) {
            self::Owner => 100,
            self::Admin => 80,
            self::Member => 50,
            self::Viewer => 10,
        };
    }
}
