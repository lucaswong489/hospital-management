<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vitals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('recorded_by')->constrained('users')->onDelete('cascade'); // nurse
            $table->decimal('blood_pressure_systolic', 5, 1)->nullable();  // e.g. 120
            $table->decimal('blood_pressure_diastolic', 5, 1)->nullable(); // e.g. 80
            $table->decimal('temperature', 4, 1)->nullable();   // e.g. 37.5
            $table->integer('heart_rate')->nullable();           // e.g. 80 bpm
            $table->decimal('weight', 5, 2)->nullable();         // e.g. 65.50 kg
            $table->decimal('height', 5, 2)->nullable();         // e.g. 170.00 cm
            $table->decimal('bmi', 4, 1)->nullable();            // auto calculated
            $table->integer('oxygen_saturation')->nullable();    // e.g. 98%
            $table->enum('status', ['Waiting', 'Ready for Doctor', 'In Consultation', 'Done'])->default('Waiting');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('vitals');
    }
};
