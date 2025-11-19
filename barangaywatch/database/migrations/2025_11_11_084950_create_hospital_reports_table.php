<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hospital_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('pending');
            $table->timestamps();

            // Ensure 1:1 mapping (an incident can be routed to only one desk)
            $table->unique('incident_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospital_reports');
    }
};
