<?php

namespace App\Enums\Habit;

enum HabitFrequencyEnum: string
{
    use InteractsWithEnum;

    case Daily = 'daily';
    case Weekly = 'weekly';
    case Monthly = 'monthly';
    case Yearly = 'yearly';
    case Custom = 'custom';
}
