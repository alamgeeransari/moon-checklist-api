<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql_checklists';

    public function up(): void
    {
        if (Schema::connection($this->connection)->hasTable('checklist_assignments')) {
            return;
        }

        $driver = config('database.connections.mysql_checklists.driver');
        $useForeignKeys = ($driver !== 'sqlite') && !app()->runningUnitTests();

        Schema::connection($this->connection)->create('checklist_assignments', function (Blueprint $table) use ($useForeignKeys) {
            $table->id();
            if ($useForeignKeys) {
                $table->foreignId('checklist_id')->constrained('checklists');
                $table->foreignId('talent_id')->constrained('talents');
                $table->foreignId('role_id')->constrained('roles');
                // delegated_by references users in primary DB; use plain integer to avoid cross-DB FK
                $table->unsignedBigInteger('delegated_by')->nullable();
            } else {
                $table->unsignedBigInteger('checklist_id');
                $table->unsignedBigInteger('talent_id');
                $table->unsignedBigInteger('role_id');
                $table->unsignedBigInteger('delegated_by')->nullable();
            }
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('checklist_assignments');
    }
};
