<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0385_supply', function (Blueprint $table) {
            $table->id();
            $table->string('contact_name');
            $table->date('contract_until')->nullable();
            $table->boolean('quality_ok')->default(false);
            $table->text('supply_note')->nullable();
            $table->string('currency_code');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0385_supply');
    }
};
