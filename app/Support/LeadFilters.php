<?php

namespace App\Support;

use App\Enums\LeadSortDirection;
use App\Enums\LeadStatus;

final class LeadFilters
{
    public const SESSION_KEY = 'lead_filters';
    public const SEARCH_MAX_LENGTH = 255;

    /**
     * @return array{search: string, status: string|null, sort: string}
     */
    public static function defaults(): array
    {
        return [
            'search' => '',
            'status' => null,
            'sort' => LeadSortDirection::default()->value,
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{search: string, status: string|null, sort: string}
     */
    public static function normalize(array $filters): array
    {
        $defaults = self::defaults();
        $status = $filters['status'] ?? null;
        $sort = $filters['sort'] ?? $defaults['sort'];

        if ($status instanceof LeadStatus) {
            $status = $status->value;
        }

        if ($sort instanceof LeadSortDirection) {
            $sort = $sort->value;
        }

        return [
            'search' => trim((string) ($filters['search'] ?? $defaults['search'])),
            'status' => is_string($status) ? LeadStatus::tryFrom($status)?->value : null,
            'sort' => is_string($sort)
                ? LeadSortDirection::tryFrom($sort)?->value ?? $defaults['sort']
                : $defaults['sort'],
        ];
    }

    /**
     * @return array{statuses: array<int, array{value: string, label: string}>, sorts: array<int, array{value: string, label: string}>, defaultStatus: string, defaultSort: string}
     */
    public static function options(): array
    {
        return [
            'statuses' => LeadStatus::options(),
            'sorts' => LeadSortDirection::options(),
            'defaultStatus' => LeadStatus::default()->value,
            'defaultSort' => LeadSortDirection::default()->value,
        ];
    }
}
