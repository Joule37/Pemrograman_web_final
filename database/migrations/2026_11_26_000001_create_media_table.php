<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->string('type')->default('anime');
            $table->text('synopsis');
            $table->json('genres')->nullable();
            $table->unsignedInteger('episodes')->nullable();
            $table->decimal('score', 3, 1)->nullable();
            $table->string('aura')->default('all');
            $table->text('image_url')->nullable();
            $table->text('external_url')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('media'); }
};
