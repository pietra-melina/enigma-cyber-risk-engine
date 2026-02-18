<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('risk_events', function (Blueprint $table) {
            $table->string('risk_level', 16)->nullable()->after('risk_score');
        });
    }

    public function down(): void
    {
        Schema::table('risk_events', function (Blueprint $table) {
            $table->dropColumn('risk_level');
        });
    }
};
