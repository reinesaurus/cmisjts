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
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();

            $table->string('reward_name', 150);

            $table->enum('reward_type', [
                'PROMO',
                'DISCOUNT',
                'CASHBACK',
                'FREEBIE',
                'OTHER'
            ])->default('OTHER');

            $table->enum('reward_status', ['ACTIVE', 'INACTIVE'])
                ->default('ACTIVE');

            $table->text('description')->nullable();

            $table->string('image_path')->nullable();

            $table->integer('point_costs');

            $table->integer('redeem_amount_limit')->nullable();

            $table->integer('per_customer_redeem_limit')->nullable();

            $table->timestamp('redeem_start_at')->nullable();

            $table->timestamp('redeem_end_at')->nullable();

            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rewards');
    }
};
