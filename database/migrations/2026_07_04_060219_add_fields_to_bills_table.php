<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('bills', function (Blueprint $table) {
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete()->after('user_id');
            $table->text('notes')->nullable()->after('status');
            $table->decimal('discount', 10, 2)->default(0)->after('total_amount');
            $table->decimal('tax', 10, 2)->default(0)->after('discount');
            $table->decimal('grand_total', 10, 2)->default(0)->after('tax');
        });
    }

    public function down(): void {
        Schema::table('bills', function (Blueprint $table) {
            $table->dropColumn(['appointment_id', 'notes', 'discount', 'tax', 'grand_total']);
        });
    }
};