<?php

namespace App\Enums\Task;

enum TaskStatusEnum: string
{
    use InteractsWithEnum;

    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Archived = 'archived';
    case Cancelled = 'cancelled';

    public function color(): string
    {
        return match ($this) {

            self::Pending => 'gray',

            self::InProgress => 'orange',

            self::Completed => 'green',

            self::Archived => 'zinc',

            self::Cancelled => 'red',
        };
    }
}
