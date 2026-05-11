<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
   Schema::create('qr_histories', function (Blueprint $table) {
    $table->id();
    $table->string('email');
    $table->string('subject');
    $table->text('message');
    $table->longText('qr_data');
    $table->boolean('is_paid')->default(false);
    $table->string('order_id')->nullable();
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_histories');
    }
};