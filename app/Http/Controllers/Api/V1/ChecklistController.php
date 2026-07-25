<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreChecklistRequest;
use App\Http\Requests\Api\V1\UpdateChecklistRequest;
use App\Models\Checklist;
use Illuminate\Http\Request;

class ChecklistController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);
        $query = Checklist::query();

        if ($request->filled('project_id')) {
            $query->where('project_id', (int) $request->input('project_id'));
        }
        if ($request->filled('task_id')) {
            $query->where('task_id', (int) $request->input('task_id'));
        }
        if ($request->filled('release_type')) {
            $query->where('release_type', $request->input('release_type'));
        }
        if ($request->filled('bug_type')) {
            $query->where('bug_type', $request->input('bug_type'));
        }

        return response()->json($query->orderByDesc('id')->paginate($perPage));
    }

    public function store(StoreChecklistRequest $request)
    {
        $checklist = Checklist::create($request->validated());
        return response()->json($checklist, 201);
    }

    public function show(Checklist $checklist)
    {
        return response()->json($checklist);
    }

    public function update(UpdateChecklistRequest $request, Checklist $checklist)
    {
        $checklist->fill($request->validated())->save();
        return response()->json($checklist);
    }

    public function destroy(Checklist $checklist)
    {
        $checklist->delete();
        return response()->json(['deleted' => true]);
    }

    public function restore(int $id)
    {
        $checklist = Checklist::withTrashed()->findOrFail($id);
        $checklist->restore();
        return response()->json($checklist);
    }

    public function forceDelete(int $id)
    {
        $checklist = Checklist::withTrashed()->findOrFail($id);
        $checklist->forceDelete();
        return response()->json(['force_deleted' => true]);
    }

    // Validation is handled by Form Request classes
}
