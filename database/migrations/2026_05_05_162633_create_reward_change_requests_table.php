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
        Schema::create('reward_change_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reward_id')
                ->nullable()
                ->constrained('rewards')
                ->nullOnDelete();

            $table->foreignId('requested_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('decided_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('reward_name', 150)->nullable();

            $table->enum('reward_type', [
                'PROMO',
                'DISCOUNT',
                'CASHBACK',
                'FREEBIE',
                'OTHER'
            ])->nullable();

            $table->enum('reward_status', ['ACTIVE', 'INACTIVE'])
                ->nullable();

            $table->text('description')->nullable();

            $table->string('image_path')->nullable();

            $table->integer('point_costs')->nullable();

            $table->integer('redeem_amount_limit')->nullable();

            $table->integer('per_customer_redeem_limit')->nullable();

            $table->json('membership_tier_ids')->nullable();

            $table->timestamp('redeem_start_at')->nullable();

            $table->timestamp('redeem_end_at')->nullable();

            $table->timestamp('requested_at')->useCurrent();

            $table->timestamp('decided_at')->nullable();

            $table->enum('change_type', ['CREATE', 'UPDATE', 'ARCHIVE']);

            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])
                ->default('PENDING');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reward_change_requests');
    }
};
