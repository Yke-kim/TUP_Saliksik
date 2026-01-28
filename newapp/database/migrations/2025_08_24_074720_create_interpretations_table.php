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
        Schema::create('interpretations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campus_id')->constrained('campuses')->onUpdate('cascade')->onDelete('cascade');
            $table->decimal('start_range', 4, 2);
            $table->decimal('end_range', 4, 2);
            $table->string('final_interpretation');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        DB::table('interpretations')->insert([
            'campus_id' => 1,
            'start_range' => 4.51,
            'end_range'   => 5.00,
            'final_interpretation' => 'Excellent; the research is highly commendable and recommended for funding without any revisions required.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('interpretations')->insert([
            'campus_id' => 1,
            'start_range' => 4.00,
            'end_range'   => 4.50,
            'final_interpretation' => 'Very Satisfactory; the research is of good quality and recommended for funding with minimal revisions.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('interpretations')->insert([
            'campus_id' => 1,
            'start_range' => 3.50,
            'end_range'   => 3.99,
            'final_interpretation' => 'Satisfactory; the research is compliant and recommended for funding with some revisions required.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('interpretations')->insert([
            'campus_id' => 1,
            'start_range' => 1.00,
            'end_range'   => 3.49,
            'final_interpretation' => 'Needs Improvement; the research requires major revision but can be considered for future funding.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('interpretations')->insert([
            'campus_id' => 2,
            'start_range' => 4.51,
            'end_range'   => 5.00,
            'final_interpretation' => 'Excellent; the research is highly commendable and recommended for funding without any revisions required. TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('interpretations')->insert([
            'campus_id' => 2,
            'start_range' => 4.00,
            'end_range'   => 4.50,
            'final_interpretation' => 'Very Satisfactory; the research is of good quality and recommended for funding with minimal revisions. TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('interpretations')->insert([
            'campus_id' => 2,
            'start_range' => 3.50,
            'end_range'   => 3.99,
            'final_interpretation' => 'Satisfactory; the research is compliant and recommended for funding with some revisions required. TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('interpretations')->insert([
            'campus_id' => 2,
            'start_range' => 1.00,
            'end_range'   => 3.49,
            'final_interpretation' => 'Needs Improvement; the research requires major revision but can be considered for future funding. TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interpretations');
    }
};
