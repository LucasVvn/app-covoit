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
        Schema::create('est_passage', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date_inscription');
            $table->foreignId('trajet_id')->references('id')->on('trajets')->onDelete('cascade');
            $table->foreignId('employe_id')->references('id')->on('employes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('est_passage');
    }
};
