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
        Schema::create('criterias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campus_id')->constrained('campuses')->onUpdate('cascade')->onDelete('cascade');
            $table->string('criteria');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        DB::table('criterias')->insert([
            'campus_id' => 1,
            'criteria' => 'The research is relevant to the TUP mandate and research agenda.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('criterias')->insert([
            'campus_id' => 1,
            'criteria' => 'di dapat makita.',
            'active' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('criterias')->insert([
            'campus_id' => 1,
            'criteria' => 'The context of the research problem has been concisely described.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('criterias')->insert([
            'campus_id' => 1,
            'criteria' => 'The objectives of the research have been clearly stated.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('criterias')->insert([
            'campus_id' => 1,
            'criteria' => 'The research is appropriate to the expertise of the author/s.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('criterias')->insert([
            'campus_id' => 1,
            'criteria' => 'The use of scientific references (e.g. ISI/Scopus/CHED-indexed journals) is evident.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('criterias')->insert([
            'campus_id' => 1,
            'criteria' => 'The methods, theories, frameworks, and procedures stated are accurate, complete, and ethical.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('criterias')->insert([
            'campus_id' => 1,
            'criteria' => 'The timeline is realistic and feasible.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('criterias')->insert([
            'campus_id' => 1,
            'criteria' => 'The budgetary requirements are cost-effective and duly justified.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('criterias')->insert([
            'campus_id' => 1,
            'criteria' => 'The expected output/outcome has a potential for publication/licensing/commercialization/adoption by the community.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('criterias')->insert([
            'campus_id' => 1,
            'criteria' => 'The proponents have credible background in delivering their research effectively, efficiently, and on-time.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('criterias')->insert([
            'campus_id' => 2,
            'criteria' => 'The research is relevant to the TUP mandate and research agenda. TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('criterias')->insert([
            'campus_id' => 2,
            'criteria' => 'di dapat makita. TUPT',
            'active' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('criterias')->insert([
            'campus_id' => 2,
            'criteria' => 'The context of the research problem has been concisely described. TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('criterias')->insert([
            'campus_id' => 2,
            'criteria' => 'The objectives of the research have been clearly stated. TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('criterias')->insert([
            'campus_id' => 2,
            'criteria' => 'The research is appropriate to the expertise of the author/s. TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('criterias')->insert([
            'campus_id' => 2,
            'criteria' => 'The use of scientific references (e.g. ISI/Scopus/CHED-indexed journals) is evident. TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('criterias')->insert([
            'campus_id' => 2,
            'criteria' => 'The methods, theories, frameworks, and procedures stated are accurate, complete, and ethical. TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('criterias')->insert([
            'campus_id' => 2,
            'criteria' => 'The timeline is realistic and feasible. TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('criterias')->insert([
            'campus_id' => 2,
            'criteria' => 'The budgetary requirements are cost-effective and duly justified. TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('criterias')->insert([
            'campus_id' => 2,
            'criteria' => 'The expected output/outcome has a potential for publication/licensing/commercialization/adoption by the community. TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('criterias')->insert([
            'campus_id' => 2,
            'criteria' => 'The proponents have credible background in delivering their research effectively, efficiently, and on-time. TUPT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('criterias');
    }
};
