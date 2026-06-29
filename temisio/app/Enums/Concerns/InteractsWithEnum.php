<?php

namespace App\Enums\Concerns;

trait InteractsWithEnum
{
    public static function values(): array
    {
        return array_column(static::cases(), 'value');
    }

    public static function labels(): array
    {
        return collect(static::cases())
            ->mapWithKeys(function ($case) {
                return [$case->value => method_exists($case, 'label')
                    ? $case->label()
                    : ucfirst(str_replace('_', ' ', $case->value))];
            })
            ->toArray();
    }

    public static function options(): array
    {
        return collect(static::cases())
            ->map(fn ($case) => [
                'value' => $case->value,
                'label' => method_exists($case, 'label')
                    ? $case->label()
                    : ucfirst(str_replace('_', ' ', $case->value)),
            ])
            ->values()
            ->all();
    }
}
