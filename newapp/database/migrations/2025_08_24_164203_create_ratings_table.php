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
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('panelist_id')->constrained('panelists')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('research_id')->constrained('research')->onUpdate('cascade')->onDelete('cascade');
            $table->decimal('average_rating', 4, 2);
            $table->foreignId('interpretation_id')->constrained('interpretations');
            $table->text('comments')->nullable();
            $table->integer('version')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_gradings');
    }
};
