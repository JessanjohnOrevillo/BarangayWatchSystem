<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // 1) Add the new columns we need
        Schema::table('hospital_reports', function (Blueprint $table) {
            if (!Schema::hasColumn('hospital_reports', 'incident_id')) {
                $table->unsignedBigInteger('incident_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('hospital_reports', 'status')) {
                $table->string('status')->default('pending')->after('incident_id');
            }
        });

        // 2) For each existing hospital report row, create an Incident row and link it
        //    Only do this for rows that don't yet have incident_id set.
        $rows = DB::table('hospital_reports')->whereNull('incident_id')->get();

        foreach ($rows as $row) {
            // Create the Incident master record from the hospital data
            $incidentId = DB::table('incidents')->insertGetId([
                'title'        => $row->title ?? '(No title)',
                'description'  => $row->description ?? '',
                'location'     => $row->location ?? null,
                'incident_at'  => $row->incident_at ?? null,
                'user_id'      => $row->user_id ?? null,
                'created_at'   => $row->created_at ?? now(),
                'updated_at'   => $row->updated_at ?? now(),
            ]);

            // Link the hospital report to the new incident
            DB::table('hospital_reports')
              ->where('id', $row->id)
              ->update(['incident_id' => $incidentId]);
        }

        // 3) Now that data is migrated, drop old standalone columns and add FK + unique
        Schema::table('hospital_reports', function (Blueprint $table) {
            // Drop columns only if they exist
            foreach (['user_id','title','description','location','incident_at'] as $col) {
                if (Schema::hasColumn('hospital_reports', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('hospital_reports', function (Blueprint $table) {
            // Add constraints/indexes
            // Make incident_id not nullable and unique (1:1)
            $table->unsignedBigInteger('incident_id')->nullable(false)->change();

            // Add FK if not existing yet
            $table->foreign('incident_id')
                  ->references('id')
                  ->on('incidents')
                  ->cascadeOnDelete();

            // Ensure uniqueness (ignore if it already exists)
            $table->unique('incident_id', 'hospital_reports_incident_id_unique');
        });
    }

    public function down(): void
    {
        // Best-effort revert: drop FK/unique and re-add the old columns (empty)
        Schema::table('hospital_reports', function (Blueprint $table) {
            // Drop constraints
            try { $table->dropForeign(['incident_id']); } catch (\Throwable $e) {}
            try { $table->dropUnique('hospital_reports_incident_id_unique'); } catch (\Throwable $e) {}

            // Re-add old columns (empty; data cannot be fully restored)
            if (!Schema::hasColumn('hospital_reports', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('hospital_reports', 'title')) {
                $table->string('title')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('hospital_reports', 'description')) {
                $table->text('description')->nullable()->after('title');
            }
            if (!Schema::hasColumn('hospital_reports', 'location')) {
                $table->string('location')->nullable()->after('description');
            }
            if (!Schema::hasColumn('hospital_reports', 'incident_at')) {
                $table->timestamp('incident_at')->nullable()->after('location');
            }

            // Keep incident_id & status for safety
        });
    }
};
