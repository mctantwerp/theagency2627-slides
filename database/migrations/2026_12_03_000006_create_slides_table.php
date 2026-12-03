<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deck_id')->constrained()->cascadeOnDelete();
            $table->foreignId('layout_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('position');
            $table->string('title');
            $table->text('body')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['deck_id', 'position']);
        });
    }
};
