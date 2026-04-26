<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('game_scores', 'mode')) {
            Schema::table('game_scores', function (Blueprint $table) {
                $table->string('mode', 24)->default('gradual')->after('survival_seconds')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('game_scores', 'mode')) {
            Schema::table('game_scores', function (Blueprint $table) {
                $table->dropIndex(['mode']);
                $table->dropColumn('mode');
            });
        }
    }
};

