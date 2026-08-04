<?php

namespace App\Http\Requests;

use App\Enums\LeadStatus;
use App\Models\Lead;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLeadRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:'.Lead::NAME_MAX_LENGTH],

            'email' => [
                'required',
                'email',
                'max:'.Lead::EMAIL_MAX_LENGTH,
                Rule::unique(Lead::class, 'email')->ignore($this->lead),
            ],

            'phone' => ['required', 'string', 'max:'.Lead::PHONE_MAX_LENGTH],

            'status' => ['required', Rule::enum(LeadStatus::class)],
        ];
    }
}
