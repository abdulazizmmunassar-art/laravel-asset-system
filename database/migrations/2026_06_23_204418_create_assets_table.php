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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم الجهاز (مثلاً: MacBook Pro)
            $table->string('serial_number')->unique(); // الرقم التسلسلي (فريد لا يتكرر)
            $table->string('type'); // نوع الجهاز (Laptop, Server, Monitor)
            $table->string('status')->default('available'); // حالة الجهاز (available, archived, under_repair)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
