<?php

namespace App\Enums\Project;

enum ProjectStatusEnum: string
{
    use InteractsWithEnum;

    case Active = 'active';
    case Completed = 'completed';
    case Archived = 'archived';

    public function color(): string
    {
        return match ($this) {
            self::Active => 'green',
            self::Completed => 'blue',
            self::Archived => 'gray',
        };
    }
}
