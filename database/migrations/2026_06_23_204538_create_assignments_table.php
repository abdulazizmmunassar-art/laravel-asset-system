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
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            // ربط الجدول بجدول المستخدمين (الموظف الذي استلم الجهاز)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // ربط الجدول بجدول الأجهزة
            $table->foreignId('asset_id')->constrained()->onDelete('cascade');
            $table->timestamp('assigned_at')->useCurrent(); // تاريخ الاستلام
            $table->timestamp('returned_at')->nullable(); // تاريخ الإرجاع (يكون فارغاً حتى يعيد الجهاز)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
