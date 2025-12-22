<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('agency_id')
                  ->constrained('agencies')
                  ->onDelete('cascade');
            
            $table->foreignId('employee_id')
                  ->constrained('employees')
                  ->onDelete('cascade');
            
            $table->string('customer_name', 255);
            $table->string('customer_email', 255);
            $table->integer('rating');
            $table->text('recommendation');
            $table->string('status', 50);
            $table->boolean('allow_publishing')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};