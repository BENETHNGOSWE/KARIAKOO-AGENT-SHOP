<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->index();
            $table->string('expense_id')->index();
            $table->date('date')->index();
            $table->string('category')->nullable();
            $table->string('description')->nullable();
            $table->bigInteger('amount')->default(0);
            $table->string('paid_to')->nullable();
            $table->string('batch_id')->nullable()->index();
            $table->string('capitalised')->default('No');
            $table->string('payment_method')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
