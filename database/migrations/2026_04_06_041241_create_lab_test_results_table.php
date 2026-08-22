<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('lab_test_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_test_id')->constrained()->onDelete('cascade');
            $table->string('parameter');      // e.g. Hemoglobin, WBC, Glucose
            $table->string('value');          // e.g. 13.5
            $table->string('unit')->nullable(); // e.g. g/dL, mmol/L
            $table->string('reference_range')->nullable(); // e.g. 12.0 - 16.0
            $table->enum('status', ['Normal', 'High', 'Low', 'Critical'])->default('Normal');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('lab_test_results');
    }
};