<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('doctor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('queue_number'); // e.g. Q001, A001
            $table->enum('type', ['General', 'Specialist', 'Emergency'])->default('General');
            $table->enum('status', ['Waiting', 'Called', 'In Consultation', 'Completed', 'Skipped'])->default('Waiting');
            $table->integer('priority')->default(0); // 0=normal, 1=priority, 2=emergency
            $table->date('queue_date');
            $table->time('check_in_time')->nullable();
            $table->time('called_time')->nullable();
            $table->time('completed_time')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('queues');
    }
};