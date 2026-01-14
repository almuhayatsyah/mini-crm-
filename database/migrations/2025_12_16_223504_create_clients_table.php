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
    Schema::create('clients', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nama Pemilik
        $table->string('business_name')->nullable(); // Nama Toko
        $table->string('phone')->unique(); // Format 628...
        $table->text('address')->nullable();
        $table->string('status')->default('lead')->index(); // lead, active, churn
        $table->text('notes')->nullable(); // Catatan buat AI
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
