<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            // ربط العقار بالمستخدم
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // بيانات العقار
            $table->string('status'); // for sale / rent
            $table->string('type'); // apartment / villa / etc
            $table->string('address');
            $table->decimal('price', 15, 2);

            $table->text('description')->nullable();
            $table->string('city')->nullable();
            $table->integer('area')->nullable();
            $table->integer('rooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->integer('floors')->nullable();

            // الصورة الرئيسية
            $table->string('main_image_path')->nullable();

            // العملة
            $table->string('currency')->default('USD');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};