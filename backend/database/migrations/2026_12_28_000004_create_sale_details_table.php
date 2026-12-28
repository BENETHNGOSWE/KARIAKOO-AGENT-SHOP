<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->index();
            $table->string('sale_id')->index();
            $table->string('line_no');
            $table->string('sku')->index();
            $table->string('description')->nullable();
            $table->integer('qty')->default(0);
            $table->bigInteger('unit_price')->default(0);
            $table->bigInteger('revenue')->default(0);
            $table->string('batch_id')->nullable()->index();
            $table->bigInteger('unit_cost')->default(0);
            $table->bigInteger('cost_total')->default(0);
            $table->bigInteger('profit')->default(0);
            $table->string('sale_type')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_details');
    }
};
