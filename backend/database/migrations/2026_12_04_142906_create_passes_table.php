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
        Schema::create('passes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('territory_id')
                ->constrained('territories')
                ->cascadeOnDelete();
            $table->foreignId('pass_duration_id')
                ->constrained('pass_durations')
                ->cascadeOnDelete();
            $table->foreignId('age_category_id')
                ->constrained('age_categories')
                ->cascadeOnDelete();
            $table->enum('travel_class', ['1st', '2nd']);
            $table->decimal('price_eur', 8, 2);
            $table->timestamps();

            $table->unique(
                ['territory_id', 'pass_duration_id', 'age_category_id', 'travel_class'],
                'passes_unique_combination'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passes');
    }
};
