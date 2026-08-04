<?php

namespace App\Enums;

enum LeadSortDirection: string
{
    case NewestFirst = 'desc';
    case OldestFirst = 'asc';

    public static function default(): self
    {
        return self::NewestFirst;
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public static function options(): array
    {
        return array_map(
            static fn (self $direction): array => [
                'value' => $direction->value,
                'label' => $direction->label(),
            ],
            self::cases(),
        );
    }

    public function label(): string
    {
        return match ($this) {
            self::NewestFirst => 'Newest First',
            self::OldestFirst => 'Oldest First',
        };
    }
}
