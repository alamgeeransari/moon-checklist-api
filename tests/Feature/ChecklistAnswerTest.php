<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChecklistAnswerTest extends TestCase
{
    use RefreshDatabase;

    public function test_checklist_answers_crud_flow(): void
    {
        // Bypass auth middleware for this feature test
        $this->withoutMiddleware();

        // Create
        $payload = [
            'checklist_id' => 1,
            'checklist_question_id' => 1,
            'talent_id' => 1,
            'answer' => 'Yes',
            'remarks' => 'Initial answer',
        ];

        $create = $this->postJson('/api/v1/checklist-answers', $payload);
        $create->assertCreated();
        $createdId = $create->json('id');

        // Index
        $index = $this->getJson('/api/v1/checklist-answers?checklist_id=1');
        $index->assertOk()->assertJsonStructure(['data']);

        // Show
        $show = $this->getJson("/api/v1/checklist-answers/{$createdId}");
        $show->assertOk()->assertJson(['id' => $createdId, 'answer' => 'Yes']);

        // Update
        $update = $this->putJson("/api/v1/checklist-answers/{$createdId}", ['answer' => 'No', 'remarks' => 'Updated']);
        $update->assertOk()->assertJson(['id' => $createdId, 'answer' => 'No']);

        // Soft delete
        $delete = $this->deleteJson("/api/v1/checklist-answers/{$createdId}");
        $delete->assertOk()->assertJson(['deleted' => true]);

        // Restore
        $restore = $this->postJson("/api/v1/checklist-answers/{$createdId}/restore");
        $restore->assertOk()->assertJson(['id' => $createdId]);

        // Force delete
        $force = $this->deleteJson("/api/v1/checklist-answers/{$createdId}/force");
        $force->assertOk()->assertJson(['force_deleted' => true]);
    }
}
