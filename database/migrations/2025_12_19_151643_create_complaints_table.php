<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('agency_id')
                  ->constrained('agencies')
                  ->onDelete('cascade');
            
            $table->foreignId('employee_id')
                  ->nullable()
                  ->constrained('employees')
                  ->onDelete('set null');
            
            $table->string('customer_name', 255);
            $table->string('customer_email', 255);
            $table->string('severity', 50);
            $table->text('description');
            $table->string('status', 50);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
