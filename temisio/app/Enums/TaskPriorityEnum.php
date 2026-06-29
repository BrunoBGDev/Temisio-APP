<?php

namespace App\Enums\Task;

enum TaskPriorityEnum: string
{
    use InteractsWithEnum;

    case None = 'none';
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Urgent = 'urgent';

    public function color(): string
    {
        return match ($this) {

            self::None => 'gray',

            self::Low => 'blue',

            self::Medium => 'yellow',

            self::High => 'orange',

            self::Urgent => 'red',
        };
    }
}
