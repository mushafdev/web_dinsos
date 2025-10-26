<?php

namespace App\Enums;

enum StatusUjianEnum: string
{
    case DRAFT = 'draft';
    case PUBLISHED = 'published';
    case COMPLETE = 'complete';

    public function label(): string
    {
        return match($this) {
            self::DRAFT => 'Draft',
            self::PUBLISHED => 'Published',
            self::COMPLETE => 'Selesai',
        };
    }
}
