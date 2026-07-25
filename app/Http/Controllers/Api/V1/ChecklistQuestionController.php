<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreChecklistQuestionRequest;
use App\Http\Requests\Api\V1\UpdateChecklistQuestionRequest;
use App\Models\ChecklistQuestion;
use Illuminate\Http\Request;

class ChecklistQuestionController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);
        $query = ChecklistQuestion::query();

        if ($request->filled('role_id')) {
            $query->where('role_id', (int) $request->input('role_id'));
        }
        if ($request->filled('code')) {
            $query->where('code', $request->input('code'));
        }
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }
        if ($request->filled('has_exception')) {
            $query->where('has_exception', filter_var($request->input('has_exception'), FILTER_VALIDATE_BOOLEAN));
        }

        return response()->json($query->orderBy('order')->orderBy('id')->paginate($perPage));
    }

    public function store(StoreChecklistQuestionRequest $request)
    {
        $item = ChecklistQuestion::create($request->validated());
        return response()->json($item, 201);
    }

    public function show(ChecklistQuestion $checklistQuestion)
    {
        return response()->json($checklistQuestion);
    }

    public function update(UpdateChecklistQuestionRequest $request, ChecklistQuestion $checklistQuestion)
    {
        $checklistQuestion->fill($request->validated())->save();
        return response()->json($checklistQuestion);
    }

    public function destroy(ChecklistQuestion $checklistQuestion)
    {
        $checklistQuestion->delete();
        return response()->json(['deleted' => true]);
    }

    public function restore(int $id)
    {
        $item = ChecklistQuestion::withTrashed()->findOrFail($id);
        $item->restore();
        return response()->json($item);
    }

    public function forceDelete(int $id)
    {
        $item = ChecklistQuestion::withTrashed()->findOrFail($id);
        $item->forceDelete();
        return response()->json(['force_deleted' => true]);
    }
}
