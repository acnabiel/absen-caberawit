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
        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type_label')->nullable(); // e.g. "SETIAP", "TGL"
            $table->string('type_value')->nullable(); // e.g. "SENIN", "RABU", "15"
            $table->string('status')->nullable(); // e.g. "Rutin", "Spesial"
            $table->string('time')->nullable(); // e.g. "15:30 - 17:00 WIB"
            $table->string('media_path')->nullable();
            $table->string('media_type')->nullable(); // 'image' or 'video'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendas');
    }
};
