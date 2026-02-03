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
        Schema::create('project_tasks', function (Blueprint $table) {
            $table->id();
            
            // Relations
            $table->foreignId('subscription_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('client_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('invoice_id')->nullable()->constrained()->onDelete('cascade');
            
            // Task Details
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('task_type', [
                'meeting',
                'photoshoot',
                'delivery',
                'payment',
                'development',
                'posting',
                'revision',
                'other'
            ])->default('other');
            
            // Schedule
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime')->nullable();
            $table->boolean('all_day')->default(false);
            
            // Status & Priority
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            
            // Team Assignment (Simple text, no auth)
            $table->string('assigned_to')->nullable();
            
            // Additional Info
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            $table->integer('reminder_before_hours')->default(24);
            
            $table->timestamps();
            
            // Indexes
            $table->index('start_datetime');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_tasks');
    }
};
