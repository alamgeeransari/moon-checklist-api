<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreChecklistAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'checklist_id' => ['required', 'integer', 'exists:mysql_checklists.checklists,id'],
            'talent_id'    => ['required', 'integer', 'exists:mysql_checklists.talents,id'],
            'role_id'      => ['required', 'integer', 'exists:mysql_checklists.roles,id'],
            'delegated_by' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }
}
