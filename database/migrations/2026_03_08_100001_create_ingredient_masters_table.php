<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredient_masters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['protein', 'vegetable', 'seasoning']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredient_masters');
    }
};
