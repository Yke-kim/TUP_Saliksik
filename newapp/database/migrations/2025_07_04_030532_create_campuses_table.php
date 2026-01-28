<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('campuses', function (Blueprint $table) {
            $table->id();
            $table->string('campus_name');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        DB::table('campuses')->insert([
            'campus_name' => 'TUP Manila'
        ]);

        DB::table('campuses')->insert([
            'campus_name' => 'TUP Taguig'
        ]);

        DB::table('campuses')->insert([
            'campus_name' => 'TUP Cavite'
        ]);

        DB::table('campuses')->insert([
            'campus_name' => 'TUP Visayas'
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campuses');
    }
};
