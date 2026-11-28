<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('scope', 10)->default('month'); // month | year
            $table->unsignedSmallInteger('jalali_year');
            $table->unsignedTinyInteger('jalali_month')->nullable();
            $table->boolean('is_done')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'scope', 'jalali_year', 'jalali_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goals');
    }
};
