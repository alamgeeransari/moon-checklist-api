<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateChecklistQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role_id'       => ['sometimes', 'integer', 'exists:mysql_checklists.roles,id'],
            'code'          => ['sometimes', 'string', 'max:255'],
            'question'      => ['sometimes', 'string'],
            'type'          => ['sometimes', Rule::in(['yes_no_na','text','checkbox'])],
            'order'         => ['sometimes', 'numeric'],
            'has_exception' => ['sometimes', 'boolean'],
        ];
    }
}
