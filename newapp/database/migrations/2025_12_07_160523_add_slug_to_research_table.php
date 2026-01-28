<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Research;

return new class extends Migration
{
    public function up()
    {
        Schema::table('research', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('id');
        });

        $researches = Research::all();
        foreach ($researches as $research) {
            $slug = Str::random(12);
            while (Research::where('slug', $slug)->exists()) {
                $slug = Str::random(12);
            }
            $research->slug = $slug;
            $research->save();
        }
    }

    public function down()
    {
        Schema::table('research', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
