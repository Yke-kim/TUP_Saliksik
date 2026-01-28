<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Panelists;

return new class extends Migration
{
    public function up()
    {
        Schema::table('panelists', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('id');
        });

        if (class_exists(Panelists::class)) {
            $panelists = Panelists::all();
            foreach ($panelists as $p) {
                $slug = Str::random(10);
                while (Panelists::where('slug', $slug)->exists()) {
                    $slug = Str::random(10);
                }
                $p->slug = $slug;
                $p->save();
            }
        }

        Schema::table('panelists', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->unique()->change();
        });
    }

    public function down()
    {
        Schema::table('panelists', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
