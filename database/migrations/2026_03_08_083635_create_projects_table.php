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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();                                    // id INT AUTO_INCREMENT PRIMARY KEY
            $table->string('name');                          // name VARCHAR(255) NOT NULL
            $table->text('description')->nullable();         // description TEXT (pode ser vazio)
            $table->string('status')->default('active');     // status VARCHAR(255) DEFAULT 'active'
            $table->timestamps();                            // created_at + updated_at TIMESTAMP
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
