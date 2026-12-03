<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brandings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('header_text');
            $table->string('watermark_text')->nullable();
            $table->boolean('is_default')->default(false)->index();
            $table->timestamps();
        });
    }
};
