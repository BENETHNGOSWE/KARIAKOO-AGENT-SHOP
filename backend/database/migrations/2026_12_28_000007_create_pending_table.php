<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pending', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->index();
            $table->string('pending_id')->index();
            $table->string('chat_id')->nullable()->index();
            $table->dateTime('created_at')->nullable();
            $table->string('summary')->nullable();
            $table->text('payload')->nullable();
            $table->string('status')->default('PENDING');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pending');
    }
};
