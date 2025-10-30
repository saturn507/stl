<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Slot;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('holds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slot_id')
                ->constrained('slots', 'slot_id')
                ->onDelete('cascade');
            $table->string('idempotency_key')->nullable(false);
            $table->enum('status', ['held', 'confirmed', 'cancelled'])->default('held');
            $table->timestamps();

            $table->index('idempotency_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('holds');
    }
};
