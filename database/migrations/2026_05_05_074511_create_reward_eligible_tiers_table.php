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
        Schema::create('reward_eligible_tiers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reward_id')
                ->constrained('rewards')
                ->cascadeOnDelete();

            $table->foreignId('membership_tier_id')
                ->constrained('membership_tiers')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['reward_id', 'membership_tier_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reward_eligible_tiers');
    }
};
