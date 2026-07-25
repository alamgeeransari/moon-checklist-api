<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateChecklistAnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'answer' => ['sometimes', Rule::in(['Yes', 'No', 'NA'])],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
