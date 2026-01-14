<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('dp_amount', 15, 2)->nullable()->after('amount')->comment('Down Payment amount');
            $table->decimal('remaining_amount', 15, 2)->nullable()->after('dp_amount')->comment('Remaining payment');
            $table->timestamp('dp_paid_at')->nullable()->after('paid_at')->comment('DP payment date');
            $table->enum('payment_type', ['full', 'dp', 'installment'])->default('full')->after('status')->comment('Payment type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['dp_amount', 'remaining_amount', 'dp_paid_at', 'payment_type']);
        });
    }
};
