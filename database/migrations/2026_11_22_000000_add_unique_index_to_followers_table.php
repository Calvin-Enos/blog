<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Remove duplicate rows and self-follows before adding the constraint.
        $keep = DB::table('followers')
            ->selectRaw('MIN(id) as id')
            ->groupBy('user_id', 'follower_id')
            ->pluck('id');

        DB::table('followers')->whereNotIn('id', $keep)->delete();
        DB::table('followers')->whereColumn('user_id', 'follower_id')->delete();

        Schema::table('followers', function (Blueprint $table) {
            $table->unique(['user_id', 'follower_id']);
        });
    }

    public function down(): void
    {
        Schema::table('followers', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'follower_id']);
        });
    }
};
