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
        Schema::create('files', function (Blueprint $table) {
          $table->uuid('id')->primary(); // Utilisation d'un UUID pour le lien public
        $table->string('original_name');
        $table->string('storage_path');
        $table->string('extension');
        $table->bigInteger('size');
        $table->timestamp('expires_at')->nullable();
        $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
