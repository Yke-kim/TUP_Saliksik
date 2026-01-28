<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Ratings;

return new class extends Migration
{
    public function up()
    {
        Schema::table('ratings', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('id');
        });

        if (class_exists(Ratings::class)) {
            $ratings = Ratings::all();
            foreach ($ratings as $r) {
                $slug = Str::random(12);
                while (Ratings::where('slug', $slug)->exists()) {
                    $slug = Str::random(12);
                }
                $r->slug = $slug;
                $r->save();
            }
        }

        Schema::table('ratings', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->unique()->change();
        });
    }

    public function down()
    {
        Schema::table('ratings', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
