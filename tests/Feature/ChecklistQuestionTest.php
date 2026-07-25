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

class ChecklistQuestionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['jwt.secret' => Str::random(32)]);
        Artisan::call('config:clear');
        Artisan::call('migrate:fresh');

        if (!Schema::connection('mysql_checklists')->hasTable('roles')) {
            Schema::connection('mysql_checklists')->create('roles', function (Blueprint $table) {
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

    public function test_checklist_question_crud_flow(): void
    {
        $token = $this->authenticate();

        DB::connection('mysql_checklists')->table('roles')->updateOrInsert(['id' => 1], ['name' => 'QA']);

        $create = $this->withHeader('Authorization', 'Bearer '.$token)->postJson('/api/v1/checklist-questions', [
            'role_id' => 1,
            'code' => 'Q-001',
            'question' => 'Is the feature documented?',
            'type' => 'yes_no_na',
            'order' => 1,
            'has_exception' => false,
        ]);
        $create->assertStatus(201)->assertJsonFragment(['code' => 'Q-001']);
        $id = $create->json('id');

        $index = $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/checklist-questions');
        $index->assertOk()->assertJsonFragment(['id' => $id]);

        $show = $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/checklist-questions/'.$id);
        $show->assertOk()->assertJsonFragment(['id' => $id]);

        $update = $this->withHeader('Authorization', 'Bearer '.$token)->putJson('/api/v1/checklist-questions/'.$id, [
            'question' => 'Is the feature fully documented?',
            'has_exception' => true,
        ]);
        $update->assertOk()->assertJsonFragment(['has_exception' => true]);

        $delete = $this->withHeader('Authorization', 'Bearer '.$token)->deleteJson('/api/v1/checklist-questions/'.$id);
        $delete->assertOk()->assertJson(['deleted' => true]);

        $restore = $this->withHeader('Authorization', 'Bearer '.$token)->postJson('/api/v1/checklist-questions/'.$id.'/restore');
        $restore->assertOk()->assertJsonFragment(['id' => $id]);

        $force = $this->withHeader('Authorization', 'Bearer '.$token)->deleteJson('/api/v1/checklist-questions/'.$id.'/force');
        $force->assertOk()->assertJson(['force_deleted' => true]);

        $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/checklist-questions/'.$id)->assertNotFound();
    }
}
