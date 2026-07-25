<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreChecklistAnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'checklist_id' => ['required', 'integer'],
            'checklist_question_id' => ['required', 'integer'],
            'talent_id' => ['required', 'integer'],
            'answer' => ['required', Rule::in(['Yes', 'No', 'NA'])],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
