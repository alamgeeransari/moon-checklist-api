<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Str;
use Tests\TestCase;
use Illuminate\Support\Facades\DB;

class ChecklistTest extends TestCase
{

    protected function setUp(): void
    {
        parent::setUp();

        // Ensure JWT has a secret during tests
        config(['jwt.secret' => Str::random(32)]);

        // Recreate default DB schema fresh for this test
        Artisan::call('migrate:fresh');

        // Minimal FK target tables on secondary connection for validation rules
        if (!Schema::connection('mysql_checklists')->hasTable('projects')) {
            Schema::connection('mysql_checklists')->create('projects', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
            });
        }
        if (!Schema::connection('mysql_checklists')->hasTable('tasks')) {
            Schema::connection('mysql_checklists')->create('tasks', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
            });
        }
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

    public function test_checklist_crud_flow(): void
    {
        $token = $this->authenticate();

        // Seed FK rows on secondary connection
        $projectId = 1; $taskId = 1;
        // Ensure FK rows exist on secondary connection
        DB::connection('mysql_checklists')->table('projects')->updateOrInsert(['id' => $projectId], ['name' => 'Demo Project']);
        DB::connection('mysql_checklists')->table('tasks')->updateOrInsert(['id' => $taskId], ['name' => 'Demo Task']);

        // Create
        $create = $this->withHeader('Authorization', 'Bearer '.$token)->postJson('/api/v1/checklists', [
            'project_id' => $projectId,
            'task_id' => $taskId,
            'version' => '1.0.0',
            'release_type' => 'Minor',
            'bug_type' => null,
            'remarks' => 'Initial',
        ]);
        $create->assertStatus(201)->assertJsonFragment(['version' => '1.0.0']);
        $id = $create->json('id');

        // Index
        $index = $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/checklists');
        $index->assertOk()->assertJsonFragment(['id' => $id]);

        // Show
        $show = $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/checklists/'.$id);
        $show->assertOk()->assertJsonFragment(['id' => $id]);

        // Update
        $update = $this->withHeader('Authorization', 'Bearer '.$token)->putJson('/api/v1/checklists/'.$id, [
            'remarks' => 'Updated notes',
        ]);
        $update->assertOk()->assertJsonFragment(['remarks' => 'Updated notes']);

        // Delete (soft delete)
        $delete = $this->withHeader('Authorization', 'Bearer '.$token)->deleteJson('/api/v1/checklists/'.$id);
        $delete->assertOk()->assertJson(['deleted' => true]);

        // Index should not include soft-deleted item
        $afterIndex = $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/checklists');
        $afterIndex->assertOk()->assertJsonMissing(['id' => $id]);

        // Restore
        $restore = $this->withHeader('Authorization', 'Bearer '.$token)->postJson('/api/v1/checklists/'.$id.'/restore');
        $restore->assertOk()->assertJsonFragment(['id' => $id]);

        // Verify it appears again
        $afterRestore = $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/checklists');
        $afterRestore->assertOk()->assertJsonFragment(['id' => $id]);

        // Force delete
        $force = $this->withHeader('Authorization', 'Bearer '.$token)->deleteJson('/api/v1/checklists/'.$id.'/force');
        $force->assertOk()->assertJson(['force_deleted' => true]);

        // Show should 404 now
        $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/checklists/'.$id)->assertNotFound();
    }
}
