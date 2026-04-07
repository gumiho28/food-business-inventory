<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
public function up(): void
{
    Schema::create('inventory_items', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // "Chicken Breast", "Soy Sauce"
        $table->string('category'); //"Meat", "Condiment"
        $table->text('description')->nullable();
        $table->decimal('quantity', 8, 2); 
        $table->string('unit'); //"kg", "liters", "pcs"
        $table->timestamps();
    });
}
