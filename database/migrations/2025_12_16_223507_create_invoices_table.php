<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('invoices', function (Blueprint $table) {
        $table->id();
        $table->foreignId('client_id')->constrained()->onDelete('cascade');
        $table->foreignId('subscription_id')->nullable()->constrained()->onDelete('set null');
        
        $table->string('invoice_number'); // INV-2025001
        $table->decimal('amount', 15, 2);
        $table->string('status')->default('unpaid')->index(); // unpaid, paid, overdue
        $table->date('due_date');
        $table->date('paid_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
