<?php

namespace App\Enums;

enum ReadingStatus: string
{
    case Reading = 'reading';
    case PlanToRead = 'plan_to_read';
    case Completed = 'completed';
    case Paused = 'paused';
    case Dropped = 'dropped';

    public function label(): string
    {
        return match ($this) {
            self::Reading => 'Reading',
            self::PlanToRead => 'Plan to Read',
            self::Completed => 'Completed',
            self::Paused => 'Paused',
            self::Dropped => 'Dropped',
        };
    }
}
