<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('patient_documents', function (Blueprint $table) {
            // Needed to display "uploader" — no such column existed on the original table.
            $table->foreignId('uploaded_by')->nullable()->after('patient_id')
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void {
        Schema::table('patient_documents', function (Blueprint $table) {
            $table->dropConstrainedForeignId('uploaded_by');
        });
    }
};
