<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateChecklistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $releaseTypes = ['Major','Minor','Patch','Hotfix','Security'];
        $bugTypes = ['Critical','High','Known Limitation'];

        return [
            'project_id'   => ['sometimes', 'integer', 'exists:mysql_checklists.projects,id'],
            'task_id'      => ['sometimes', 'nullable', 'integer', 'exists:mysql_checklists.tasks,id'],
            'version'      => ['sometimes', 'string', 'max:255'],
            'release_type' => ['sometimes', Rule::in($releaseTypes)],
            'bug_type'     => ['sometimes', 'nullable', Rule::in($bugTypes)],
            'remarks'      => ['sometimes', 'nullable', 'string'],
        ];
    }
}
