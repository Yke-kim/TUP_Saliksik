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
        Schema::create('rating_legend', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campus_id')->constrained('campuses')->onUpdate('cascade')->onDelete('cascade');
            $table->integer('score');
            $table->string('description');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        DB::table('rating_legend')->insert([
            'campus_id' => 1,
            'score' => 6,
            'description' => 'Excellent',
            'active' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('rating_legend')->insert([
            'campus_id' => 1,
            'score' => 5,
            'description' => 'Strongly Agree',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('rating_legend')->insert([
            'campus_id' => 1,
            'score' => 4,
            'description' => 'Agree',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('rating_legend')->insert([
            'campus_id' => 1,
            'score' => 3,
            'description' => 'Neither Disagree nor Agree',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('rating_legend')->insert([
            'campus_id' => 1,
            'score' => 2,
            'description' => 'Disagree',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('rating_legend')->insert([
            'campus_id' => 1,
            'score' => 1,
            'description' => 'Strongly Disagree',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('rating_legend')->insert([
            'campus_id' => 2,
            'score' => 6,
            'description' => 'Excellent',
            'active' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('rating_legend')->insert([
            'campus_id' => 2,
            'score' => 5,
            'description' => 'Strongly Agree TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('rating_legend')->insert([
            'campus_id' => 2,
            'score' => 4,
            'description' => 'Agree TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('rating_legend')->insert([
            'campus_id' => 2,
            'score' => 3,
            'description' => 'Neither Disagree nor Agree TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('rating_legend')->insert([
            'campus_id' => 2,
            'score' => 2,
            'description' => 'Disagree TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('rating_legend')->insert([
            'campus_id' => 2,
            'score' => 1,
            'description' => 'Strongly Disagree TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rating_legend');
    }
};
