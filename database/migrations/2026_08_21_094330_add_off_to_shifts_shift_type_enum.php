<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The Shift form (and its controller validation) has always offered "Off" as
 * a shift_type option, but the DB enum only allowed Morning/Afternoon/Night —
 * selecting "Off" caused a 500 (data truncated) error. This adds the missing
 * enum value so the DB accepts exactly what the app already validates/sends.
 */
return new class extends Migration {
    public function up(): void {
        DB::statement("ALTER TABLE shifts MODIFY shift_type ENUM('Morning', 'Afternoon', 'Night', 'Off') NOT NULL");
    }

    public function down(): void {
        // Revert only if no 'Off' rows exist, to avoid truncation on rollback.
        if (DB::table('shifts')->where('shift_type', 'Off')->doesntExist()) {
            DB::statement("ALTER TABLE shifts MODIFY shift_type ENUM('Morning', 'Afternoon', 'Night') NOT NULL");
        }
    }
};
