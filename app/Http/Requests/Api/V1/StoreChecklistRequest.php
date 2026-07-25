<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreChecklistRequest extends FormRequest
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
            'project_id'   => ['required', 'integer', 'exists:mysql_checklists.projects,id'],
            'task_id'      => ['nullable', 'integer', 'exists:mysql_checklists.tasks,id'],
            'version'      => ['required', 'string', 'max:255'],
            'release_type' => ['required', Rule::in($releaseTypes)],
            'bug_type'     => ['nullable', Rule::in($bugTypes)],
            'remarks'      => ['nullable', 'string'],
        ];
    }
}
