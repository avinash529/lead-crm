<?php

namespace App\Http\Requests;

use App\Enums\LeadSortDirection;
use App\Enums\LeadStatus;
use App\Support\LeadFilters;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterLeadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:'.LeadFilters::SEARCH_MAX_LENGTH],
            'status' => ['nullable', Rule::enum(LeadStatus::class)],
            'sort' => ['required', Rule::enum(LeadSortDirection::class)],
        ];
    }

    /**
     * @return array{search: string, status: string|null, sort: string}
     */
    public function filters(): array
    {
        return LeadFilters::normalize($this->validated());
    }
}
