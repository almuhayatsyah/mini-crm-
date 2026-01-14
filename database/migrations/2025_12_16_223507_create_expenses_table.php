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
    Schema::create('expenses', function (Blueprint $table) {
        $table->id();
        $table->string('description'); // "Bayar VPS DigitalOcean"
        $table->decimal('amount', 15, 2);
        $table->string('category')->default('operational'); // server, domain, tools, ads, other
        $table->date('expense_date');
        $table->string('receipt_image')->nullable(); // Path foto struk
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
