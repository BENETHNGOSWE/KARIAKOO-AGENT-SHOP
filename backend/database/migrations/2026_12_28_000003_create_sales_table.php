<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->index();
            $table->string('sale_id')->index();
            $table->date('date')->index();
            $table->string('type')->default('individual');
            $table->string('items_summary')->nullable();
            $table->integer('total_pairs')->default(0);
            $table->bigInteger('total_amount')->default(0);
            $table->bigInteger('total_cost')->default(0);
            $table->bigInteger('total_profit')->default(0);
            $table->float('margin_pct')->default(0);
            $table->string('payment_method')->nullable();
            $table->string('customer')->nullable();
            $table->string('message_id')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('Confirmed');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
