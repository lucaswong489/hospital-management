<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('lab_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('medical_record_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('requested_by')->constrained('users')->onDelete('cascade'); // doctor
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null'); // nurse/lab
            $table->enum('test_type', ['Blood Test', 'Urine Test', 'X-Ray', 'ECG', 'Other']);
            $table->string('test_name'); // e.g. Full Blood Count, Urine FEME
            $table->text('clinical_notes')->nullable(); // doctor's reason
            $table->enum('status', ['Pending', 'Processing', 'Completed', 'Cancelled'])->default('Pending');
            $table->date('requested_date');
            $table->date('completed_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('lab_tests');
    }
};