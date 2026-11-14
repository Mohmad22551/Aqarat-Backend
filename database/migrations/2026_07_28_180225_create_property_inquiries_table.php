<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_inquiries', function (Blueprint $table) {
            $table->id();

            // العقار المطلوب
            $table->foreignId('property_id')
                ->constrained()
                ->cascadeOnDelete();

            // المستخدم الذي أرسل الطلب
            $table->foreignId('sender_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // مالك العقار
            $table->foreignId('owner_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('phone')->nullable();

            $table->text('message')->nullable();

            $table->string('status')
                ->default('new');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_inquiries');
    }
};