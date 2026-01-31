<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('item_matches', function (Blueprint $table) {
        $table->id();

        $table->foreignId('lost_item_id')->constrained('items')->cascadeOnDelete();
        $table->foreignId('found_item_id')->constrained('items')->cascadeOnDelete();

        $table->enum('status', ['suggested', 'confirmed'])->default('suggested');

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_matches');
    }
};
