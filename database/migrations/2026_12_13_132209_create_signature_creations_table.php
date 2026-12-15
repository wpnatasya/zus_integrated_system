<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('signature_creations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('drink_name');

            $table->text('description')->nullable();

            $table->string('base_drink')->nullable();

            $table->string('syrup')->nullable();

            $table->string('milk_option')->nullable();

            $table->string('topping')->nullable();

            $table->string('image')->nullable();

            $table->boolean('is_approved')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('signature_creations');
    }
};