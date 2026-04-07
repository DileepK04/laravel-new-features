<?php

namespace App\Enum;

enum BlogStatus: string
{
    case DRAFT = 'draft';
    case PUBLISHED = 'published';

    // Pro-tip: Add a label method for your UI
    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Saved as Draft',
            self::PUBLISHED => 'Live on Site',
        };
    }
}
