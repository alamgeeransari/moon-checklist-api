<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ChecklistController;
use App\Http\Controllers\Api\V1\ChecklistQuestionController;
use App\Http\Controllers\Api\V1\ChecklistAssignmentController;
use App\Http\Controllers\Api\V1\ChecklistAnswerController;

Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'version' => 'v1']);
})->name('health');

Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->name('login');

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me'])->name('me');
        Route::post('refresh', [AuthController::class, 'refresh'])->name('refresh');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    });
});

// Checklist CRUD (protected)
Route::middleware('auth:api')->group(function () {
    Route::apiResource('checklists', ChecklistController::class);
    Route::post('checklists/{id}/restore', [ChecklistController::class, 'restore'])->name('checklists.restore');
    Route::delete('checklists/{id}/force', [ChecklistController::class, 'forceDelete'])->name('checklists.force-delete');

    Route::apiResource('checklist-questions', ChecklistQuestionController::class);
    Route::post('checklist-questions/{id}/restore', [ChecklistQuestionController::class, 'restore'])->name('checklist-questions.restore');
    Route::delete('checklist-questions/{id}/force', [ChecklistQuestionController::class, 'forceDelete'])->name('checklist-questions.force-delete');

    Route::apiResource('checklist-assignments', ChecklistAssignmentController::class);
    Route::post('checklist-assignments/{id}/restore', [ChecklistAssignmentController::class, 'restore'])->name('checklist-assignments.restore');
    Route::delete('checklist-assignments/{id}/force', [ChecklistAssignmentController::class, 'forceDelete'])->name('checklist-assignments.force-delete');

    Route::apiResource('checklist-answers', ChecklistAnswerController::class);
    Route::post('checklist-answers/{id}/restore', [ChecklistAnswerController::class, 'restore'])->name('checklist-answers.restore');
    Route::delete('checklist-answers/{id}/force', [ChecklistAnswerController::class, 'forceDelete'])->name('checklist-answers.force-delete');
});
