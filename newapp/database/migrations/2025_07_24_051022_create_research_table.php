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
        Schema::create('research', function (Blueprint $table) {
            $table->id();
            $table->foreignId('users_id')->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('old_research_id')->nullable()->constrained('research')->onUpdate('cascade')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('thematic_area_id')->nullable()->constrained('thematic_area')->onUpdate('cascade')->onDelete('set null');
            $table->foreignId('proposal_status_id')->constrained('proposal_status');
            $table->date('date_submitted')->nullable();
            $table->decimal('budget', 15, 2)->nullable();
            $table->integer('duration_months')->nullable();
            $table->date('date_started')->nullable()->default(null);
            $table->date('date_completed')->nullable()->default(null);
            $table->boolean('contract_submitted')->default(false);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research');
    }
};
