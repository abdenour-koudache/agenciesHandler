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
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id(); // Creates SERIAL PRIMARY KEY
            
            // Foreign key to agencies table
            $table->unsignedBigInteger('agency_id');
            $table->foreign('agency_id')
                  ->references('id')
                  ->on('agencies')
                  ->onDelete('cascade');
            
            // Foreign key to employees table
            $table->unsignedBigInteger('employee_id');
            $table->foreign('employee_id')
                  ->references('id')
                  ->on('employees')
                  ->onDelete('cascade');
            
            $table->string('customer_name', 255);
            $table->string('customer_email', 255);
            $table->integer('rating');
            $table->text('comments')->nullable();
            $table->string('status', 50);
            $table->timestamp('created_at')->useCurrent();
            
        });
        // Add CHECK constraint for rating
        DB::statement('ALTER TABLE feedbacks ADD CONSTRAINT rating_check CHECK (rating >= 1 AND rating <= 5)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
