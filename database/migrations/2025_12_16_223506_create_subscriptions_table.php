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
    Schema::create('subscriptions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('client_id')->constrained()->onDelete('cascade');
        $table->foreignId('service_id')->constrained()->onDelete('restrict');
        
        // Data Aset Teknis
        $table->string('domain')->nullable(); // tokoadil.com
        $table->string('hosting_provider')->nullable(); // Vercel, VPS
        $table->string('repo_link')->nullable(); // GitHub Link
        
        $table->date('start_date')->nullable();
        $table->date('expired_at')->nullable(); // PENTING buat warning
        $table->string('status')->default('active')->index(); // active, expired, suspended
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
