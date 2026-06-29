<?php

namespace App\Enums\Project;

enum ProjectRoleEnum: string
{
    use InteractsWithEnum;

    case Owner = 'owner';
    case Manager = 'manager';
    case Member = 'member';
    case Viewer = 'viewer';

    public function label(): string
    {
        return match ($this) {
            self::Owner => 'Owner',
            self::Manager => 'Manager',
            self::Member => 'Member',
            self::Viewer => 'Viewer',
        };
    }
}
