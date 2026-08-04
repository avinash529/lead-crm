<?php

namespace App\Models;

use App\Enums\LeadStatus;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    public const NAME_MAX_LENGTH = 255;
    public const EMAIL_MAX_LENGTH = 191;
    public const PHONE_MAX_LENGTH = 20;
    public const DEFAULT_SORT_COLUMN = 'created_at';
    public const PER_PAGE = 10;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'status',
    ];

    protected $casts = [
        'status' => LeadStatus::class,
    ];
}
