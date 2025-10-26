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
        Schema::create('writing_kategories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('writing_id')->nullable();
            $table->foreign('writing_id')->references('id')->on('writings')->onUpdate('cascade')->onDelete('cascade');
            
            $table->unsignedBigInteger('kategori_writing_id')->nullable();
            $table->foreign('kategori_writing_id')->references('id')->on('kategori_writings')->onUpdate('cascade')->onDelete('restrict');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('writing_kategories');
    }
};
