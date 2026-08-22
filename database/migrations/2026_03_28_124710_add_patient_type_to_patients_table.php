<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('patients', function (Blueprint $table) {
            $table->enum('patient_type', ['Outpatient', 'Inpatient'])->default('Outpatient')->after('status');
            $table->date('admission_date')->nullable()->after('patient_type');
            $table->date('discharge_date')->nullable()->after('admission_date');
            $table->string('ward')->nullable()->after('discharge_date');
            $table->string('bed_number')->nullable()->after('ward');
        });
    }

    public function down(): void {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['patient_type', 'admission_date', 'discharge_date', 'ward', 'bed_number']);
        });
    }
};

