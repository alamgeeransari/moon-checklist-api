<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql_checklists';

    public function up(): void
    {
        if (Schema::connection($this->connection)->hasTable('checklist_questions')) {
            return;
        }

        $driver = config('database.connections.mysql_checklists.driver');
        $useForeignKeys = ($driver !== 'sqlite') && !app()->runningUnitTests();

        Schema::connection($this->connection)->create('checklist_questions', function (Blueprint $table) use ($useForeignKeys) {
            $table->id();
            if ($useForeignKeys) {
                $table->foreignId('role_id')->constrained();
            } else {
                $table->unsignedBigInteger('role_id');
            }
            $table->string('code');
            $table->text('question');
            $table->enum('type', ['yes_no_na','text','checkbox']);
            $table->float('order')->default(0);
            $table->boolean('has_exception')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('checklist_questions');
    }
};
