<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->string('category');                         // anime | drama | manga | novel
            $table->json('genres');                             // ["action","drama"]
            $table->decimal('rating', 3, 1)->default(0);        // 0.0 - 10.0
            $table->text('synopsis')->nullable();
            $table->unsignedInteger('total_units')->default(0); // episode / chapter / volume
            $table->string('creator')->nullable();              // penulis (manga & novel)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
