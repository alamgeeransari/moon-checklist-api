<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreChecklistQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role_id'       => ['required', 'integer', 'exists:mysql_checklists.roles,id'],
            'code'          => ['required', 'string', 'max:255'],
            'question'      => ['required', 'string'],
            'type'          => ['required', Rule::in(['yes_no_na','text','checkbox'])],
            'order'         => ['nullable', 'numeric'],
            'has_exception' => ['nullable', 'boolean'],
        ];
    }
}
