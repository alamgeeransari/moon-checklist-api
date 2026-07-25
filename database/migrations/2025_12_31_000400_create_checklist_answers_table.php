<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * The database connection to use.
     */
    protected $connection = 'mysql_checklists';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = config('database.connections.mysql_checklists.driver');
        $isTesting = app()->environment('testing');

        Schema::connection($this->connection)->create('checklist_answers', function (Blueprint $table) use ($driver, $isTesting) {
            $table->id();
            $table->unsignedBigInteger('checklist_id');
            $table->unsignedBigInteger('checklist_question_id');
            $table->unsignedBigInteger('talent_id');
            $table->enum('answer', ['Yes', 'No', 'NA']);
            $table->text('remarks')->nullable();
            $table->softDeletes();
            $table->timestamps();

            // Indexes for fast lookups
            $table->index(['checklist_id']);
            $table->index(['checklist_question_id']);
            $table->index(['talent_id']);

            // Add foreign keys only when not testing and not sqlite
            if (!$isTesting && $driver !== 'sqlite') {
                $table->foreign('checklist_id')->references('id')->on('checklists')->onDelete('cascade');
                $table->foreign('checklist_question_id')->references('id')->on('checklist_questions')->onDelete('cascade');
                // Cross-DB FK for talent/users is not reliable; store as unsignedBigInteger without FK
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('checklist_answers');
    }
};
