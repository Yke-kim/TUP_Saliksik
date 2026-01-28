<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\SystemManagement;

return new class extends Migration
{
    public function up()
    {
        Schema::table('system_management', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('id');
        });
        
        $items = SystemManagement::all();
        foreach ($items as $item) {
            $slug = Str::random(15);
            while (SystemManagement::where('slug', $slug)->exists()) {
                $slug = Str::random(15);
            }
            $item->slug = $slug;
            $item->save();
        }

        Schema::table('system_management', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->unique()->change();
        });
    }

    public function down()
    {
        Schema::table('system_management', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
