<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Files;

return new class extends Migration
{
    public function up()
    {
        Schema::table('files', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('id');
        });

        $files = Files::all();
        foreach ($files as $file) {
            $slug = Str::random(12);
            while (Files::where('slug', $slug)->exists()) {
                $slug = Str::random(12);
            }
            $file->slug = $slug;
            $file->save();
        }

        Schema::table('files', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->unique()->change();
        });
    }

    public function down()
    {
        Schema::table('files', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};