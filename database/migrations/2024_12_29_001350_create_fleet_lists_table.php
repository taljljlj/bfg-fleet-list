<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fleet_lists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('faction_id')->constrained('factions');
            $table->smallInteger('attack_rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fleet_lists');
    }
};
