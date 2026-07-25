<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Str;
use Tests\TestCase;

class ChecklistAssignmentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['jwt.secret' => Str::random(32)]);
        Artisan::call('config:clear');
        Artisan::call('migrate:fresh');

        // Ensure secondary tables exist for validation
        if (!Schema::connection('mysql_checklists')->hasTable('roles')) {
            Schema::connection('mysql_checklists')->create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
            });
        }
        if (!Schema::connection('mysql_checklists')->hasTable('talents')) {
            Schema::connection('mysql_checklists')->create('talents', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
            });
        }
        // Seed required secondary rows
        \DB::connection('mysql_checklists')->table('roles')->updateOrInsert(['id' => 1], ['name' => 'QA']);
        \DB::connection('mysql_checklists')->table('talents')->updateOrInsert(['id' => 1], ['name' => 'John Doe']);
        // Checklist row (requires minimal fields)
        \DB::connection('mysql_checklists')->table('checklists')->updateOrInsert(['id' => 1], [
            'project_id' => 1,
            'task_id' => 1,
            'version' => '1.0.0',
            'release_type' => 'Minor',
            'bug_type' => null,
            'remarks' => 'Seeded',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function authenticate(): string
    {
        $password = 'secret1234';
        $user = User::factory()->create([
            'password' => Hash::make($password),
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => $password,
        ]);

        $response->assertStatus(200)->assertJsonStructure(['access_token']);
        return $response->json('access_token');
    }

    public function test_checklist_assignment_crud_flow(): void
    {
        $token = $this->authenticate();
        $userId = User::query()->value('id');

        $create = $this->withHeader('Authorization', 'Bearer '.$token)->postJson('/api/v1/checklist-assignments', [
            'checklist_id' => 1,
            'talent_id' => 1,
            'role_id' => 1,
            'delegated_by' => $userId,
        ]);
        $create->assertStatus(201);
        $id = $create->json('id');

        $index = $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/checklist-assignments');
        $index->assertOk()->assertJsonFragment(['id' => $id]);

        $show = $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/checklist-assignments/'.$id);
        $show->assertOk()->assertJsonFragment(['id' => $id]);

        $update = $this->withHeader('Authorization', 'Bearer '.$token)->putJson('/api/v1/checklist-assignments/'.$id, [
            'delegated_by' => null,
        ]);
        $update->assertOk()->assertJsonFragment(['delegated_by' => null]);

        $delete = $this->withHeader('Authorization', 'Bearer '.$token)->deleteJson('/api/v1/checklist-assignments/'.$id);
        $delete->assertOk()->assertJson(['deleted' => true]);

        $restore = $this->withHeader('Authorization', 'Bearer '.$token)->postJson('/api/v1/checklist-assignments/'.$id.'/restore');
        $restore->assertOk()->assertJsonFragment(['id' => $id]);

        $force = $this->withHeader('Authorization', 'Bearer '.$token)->deleteJson('/api/v1/checklist-assignments/'.$id.'/force');
        $force->assertOk()->assertJson(['force_deleted' => true]);

        $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/checklist-assignments/'.$id)->assertNotFound();
    }
}
