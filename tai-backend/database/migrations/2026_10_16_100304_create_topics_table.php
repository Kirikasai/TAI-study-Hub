<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topics', function (Blueprint $table) {
            $table->id();

            $table->foreignId('block_id')
                ->constrained('blocks')
                ->cascadeOnDelete();

            $table->unsignedInteger('number');

            $table->string('title');

            $table->longText('content')->nullable();
            $table->longText('summary')->nullable();

            $table->timestamps();

            $table->unique(['block_id', 'number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topics');
    }
};
