<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->index();
            $table->string('batch_id')->index();
            $table->string('batch_name')->nullable();
            $table->date('date');
            $table->date('purchased_date')->nullable();
            $table->string('sku')->index();
            $table->string('description')->nullable();
            $table->string('category')->nullable();
            $table->integer('qty')->default(0);
            $table->bigInteger('unit_cost')->default(0);
            $table->bigInteger('total_purchase')->default(0);
            $table->bigInteger('extra_costs')->default(0);
            $table->string('allocation_method')->nullable();
            $table->bigInteger('landed_unit_cost')->default(0);
            $table->bigInteger('total_landed_cost')->default(0);
            $table->string('supplier')->nullable();
            $table->string('status')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
