<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();                                                    // id
            $table->foreignId('project_id')->constrained()->cascadeOnDelete(); // FK → projects.id
            $table->string('title');                                         // title VARCHAR(255)
            $table->text('description')->nullable();                         // description TEXT
            $table->string('status')->default('todo');                       // todo/in_progress/done
            $table->string('priority')->default('medium');                   // low/medium/high
            $table->date('due_date')->nullable();                            // data de vencimento
            $table->softDeletes();                                           // deleted_at (soft delete)
            $table->timestamps();                                            // created_at + updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
