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
        Schema::create('kpis', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('agency_id')
                  ->constrained('agencies')
                  ->onDelete('cascade');
            
            $table->foreignId('employee_id')
                  ->constrained('employees')
                  ->onDelete('cascade');
            
            $table->date('date');
            $table->decimal('satisfaction', 4, 2)->nullable();
            $table->integer('total_feedback')->nullable();
            $table->decimal('average_rating', 4, 2)->nullable();
            $table->timestamp('created_at')->useCurrent();
            
            // Optional: Add unique constraint to prevent duplicate entries for same date
            $table->unique(['agency_id', 'employee_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kpis');
    }
};