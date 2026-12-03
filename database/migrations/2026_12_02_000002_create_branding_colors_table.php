<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branding_colors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branding_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('hex', 7);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });
    }
};
