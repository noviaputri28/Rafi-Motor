<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('check_outs', function (Blueprint $table) {
            $table->id();
            $table->string('check_out_number', 30)->unique();
            $table->foreignId('reservation_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('check_out_date');
            $table->string('status', 20)->default('draft')->index();
            $table->string('customer_signature_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->timestamps();

            $table->index(['reservation_id', 'status']);
        });

        Schema::create('check_out_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('check_out_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reservation_item_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();
            $table->json('checklist')->nullable();
            $table->text('condition_notes')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamps();
        });

        Schema::create('check_ins', function (Blueprint $table) {
            $table->id();
            $table->string('check_in_number', 30)->unique();
            $table->foreignId('check_out_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('return_date');
            $table->string('status', 20)->default('draft')->index();
            $table->text('notes')->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('check_in_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('check_in_id')->constrained()->cascadeOnDelete();
            $table->foreignId('check_out_item_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();
            $table->json('checklist')->nullable();
            $table->text('condition_notes')->nullable();
            $table->string('result_status', 30);
            $table->decimal('late_fee', 15, 2)->default(0);
            $table->decimal('damage_fee', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('check_in_items');
        Schema::dropIfExists('check_ins');
        Schema::dropIfExists('check_out_items');
        Schema::dropIfExists('check_outs');
    }
};
