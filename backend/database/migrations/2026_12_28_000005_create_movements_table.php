<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->index();
            $table->string('movement_id')->index();
            $table->string('datetime')->nullable();
            $table->date('date')->index();
            $table->string('sku')->index();
            $table->string('batch_id')->nullable()->index();
            $table->string('movement_type');
            $table->integer('qty_in')->default(0);
            $table->integer('qty_out')->default(0);
            $table->bigInteger('unit_cost')->default(0);
            $table->string('reference_id')->nullable();
            $table->string('note')->nullable();
            $table->string('user')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movements');
    }
};
