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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id(); // معرف-id
            
            // العلاقات مع الجداول الأخرى (حسب الخطوط المتصلة بالمخطط)
            $table->foreignId('property_id')->constrained('properties')->onDelete('cascade'); // العقار
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // الطرف الآخر (المستأجر/المشتري)

          
            $table->text('rental_details')->nullable(); 
            $table->text('financial_terms')->nullable(); 
            $table->date('start_date'); 
            $table->date('end_date');   
            $table->timestamps();
        });
    }  /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
