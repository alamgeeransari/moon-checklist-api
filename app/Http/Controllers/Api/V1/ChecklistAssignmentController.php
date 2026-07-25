<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreChecklistAssignmentRequest;
use App\Http\Requests\Api\V1\UpdateChecklistAssignmentRequest;
use App\Models\ChecklistAssignment;
use Illuminate\Http\Request;

class ChecklistAssignmentController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);
        $query = ChecklistAssignment::query();

        foreach (['checklist_id','talent_id','role_id','delegated_by'] as $field) {
            if ($request->filled($field)) {
                $query->where($field, (int) $request->input($field));
            }
        }

        return response()->json($query->orderByDesc('id')->paginate($perPage));
    }

    public function store(StoreChecklistAssignmentRequest $request)
    {
        $item = ChecklistAssignment::create($request->validated());
        return response()->json($item, 201);
    }

    public function show(ChecklistAssignment $checklistAssignment)
    {
        return response()->json($checklistAssignment);
    }

    public function update(UpdateChecklistAssignmentRequest $request, ChecklistAssignment $checklistAssignment)
    {
        $checklistAssignment->fill($request->validated())->save();
        return response()->json($checklistAssignment);
    }

    public function destroy(ChecklistAssignment $checklistAssignment)
    {
        $checklistAssignment->delete();
        return response()->json(['deleted' => true]);
    }

    public function restore(int $id)
    {
        $item = ChecklistAssignment::withTrashed()->findOrFail($id);
        $item->restore();
        return response()->json($item);
    }

    public function forceDelete(int $id)
    {
        $item = ChecklistAssignment::withTrashed()->findOrFail($id);
        $item->forceDelete();
        return response()->json(['force_deleted' => true]);
    }
}
