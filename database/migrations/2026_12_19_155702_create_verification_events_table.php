<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('verification_events', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('document_id')->nullable()->constrained('documents')->cascadeOnDelete();
            $table->string('outcome', 32);
            $table->boolean('integrity_match')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestampTz('created_at')->nullable();
        });

        DB::statement('ALTER TABLE verification_events ADD COLUMN ip_address inet');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verification_events');
    }
};
