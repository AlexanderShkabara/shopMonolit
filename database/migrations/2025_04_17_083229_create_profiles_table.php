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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('second_name')->nullable();
            $table->string('third_name')->nullable();
            $table->unsignedSmallInteger('gender')->nullable();
            $table->decimal('balance')->nullable();
            $table->string('phone')->nullable();
            $table->string('medical_card')->nullable();
            $table->date('birthday_at')->nullable();
            $table->foreignId('user_id')->index()->nullable()
                ->constrained('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
