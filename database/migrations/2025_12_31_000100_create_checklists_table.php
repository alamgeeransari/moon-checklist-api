<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Use the secondary checklist connection.
     */
    protected $connection = 'mysql_checklists';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::connection($this->connection)->hasTable('checklists')) {
            return;
        }
        $driver = config('database.connections.mysql_checklists.driver');
        $useForeignKeys = $driver !== 'sqlite';

        Schema::connection($this->connection)->create('checklists', function (Blueprint $table) use ($useForeignKeys) {
            $table->id();
            if ($useForeignKeys) {
                $table->foreignId('project_id')->constrained();
                $table->foreignId('task_id')->nullable()->constrained();
            } else {
                $table->unsignedBigInteger('project_id');
                $table->unsignedBigInteger('task_id')->nullable();
            }
            $table->string('version');
            $table->enum('release_type', ['Major','Minor','Patch','Hotfix','Security']);
            $table->enum('bug_type', ['Critical','High','Known Limitation'])->nullable();
            $table->text('remarks')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('checklists');
    }
};
