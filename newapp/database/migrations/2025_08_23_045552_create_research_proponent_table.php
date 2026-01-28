<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('research_proponents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_id')->constrained('research')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('users_id')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('set null');
            $table->string('name')->nullable(); // name is optional (only used when no users_id exists)
            $table->string('sex')->nullable();
            $table->foreignId('researcher_category_id')->nullable()->constrained('researcher_categories')->onUpdate('cascade')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_proponents');
    }
};
