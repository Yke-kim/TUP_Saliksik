<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); //User
            $table->string('event'); // Action (Created, Updated, Deleted)
            $table->morphs('auditable'); 
            
            $table->text('old_values')->nullable(); // Previous state
            $table->text('new_values')->nullable(); // New state 
            $table->string('user_agent')->nullable(); // Browser info
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('audit_logs');
    }
};