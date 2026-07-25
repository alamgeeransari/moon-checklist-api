<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreChecklistAnswerRequest;
use App\Http\Requests\UpdateChecklistAnswerRequest;
use App\Models\ChecklistAnswer;
use Illuminate\Http\Request;

class ChecklistAnswerController extends Controller
{
    public function index(Request $request)
    {
        $query = ChecklistAnswer::query();

        if ($request->filled('checklist_id')) {
            $query->where('checklist_id', $request->integer('checklist_id'));
        }
        if ($request->filled('checklist_question_id')) {
            $query->where('checklist_question_id', $request->integer('checklist_question_id'));
        }
        if ($request->filled('talent_id')) {
            $query->where('talent_id', $request->integer('talent_id'));
        }

        return response()->json($query->paginate($request->integer('per_page', 15)));
    }

    public function store(StoreChecklistAnswerRequest $request)
    {
        $answer = ChecklistAnswer::create($request->validated());
        return response()->json($answer, 201);
    }

    public function show(ChecklistAnswer $checklistAnswer)
    {
        return response()->json($checklistAnswer->toArray());
    }

    public function update(UpdateChecklistAnswerRequest $request, ChecklistAnswer $checklistAnswer)
    {
        $checklistAnswer->update($request->validated());
        return response()->json($checklistAnswer);
    }

    public function destroy(ChecklistAnswer $checklistAnswer)
    {
        $checklistAnswer->delete();
        return response()->json(['deleted' => true]);
    }

    public function restore($id)
    {
        $answer = ChecklistAnswer::withTrashed()->findOrFail($id);
        $answer->restore();
        return response()->json($answer);
    }

    public function forceDelete($id)
    {
        $answer = ChecklistAnswer::withTrashed()->findOrFail($id);
        $answer->forceDelete();
        return response()->json(['force_deleted' => true]);
    }
}
