<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('incidents', function (Blueprint $table) {
            $table->string('location')->nullable()->after('description');
            $table->dateTime('incident_at')->nullable()->after('location');
        });
    }

    public function down(): void {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropColumn(['location', 'incident_at']);
        });
    }
};
