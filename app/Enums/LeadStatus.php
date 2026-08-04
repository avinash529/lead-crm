<?php

namespace App\Enums;

enum LeadStatus: string
{
    case NewLead = 'New';
    case Contacted = 'Contacted';
    case Converted = 'Converted';

    public static function default(): self
    {
        return self::NewLead;
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(
            static fn (self $status): string => $status->value,
            self::cases(),
        );
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public static function options(): array
    {
        return array_map(
            static fn (self $status): array => [
                'value' => $status->value,
                'label' => $status->label(),
            ],
            self::cases(),
        );
    }

    public function label(): string
    {
        return match ($this) {
            self::NewLead => 'New',
            self::Contacted => 'Contacted',
            self::Converted => 'Converted',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::NewLead => 'bg-blue-500',
            self::Contacted => 'bg-yellow-500',
            self::Converted => 'bg-green-600',
        };
    }
}
