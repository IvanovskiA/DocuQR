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
        Schema::create('document_attestations', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('document_id')->constrained('documents')->cascadeOnDelete();
            $table->foreignId('verification_event_id')->nullable()->constrained('verification_events')->nullOnDelete();
            $table->string('attestation_status', 16);
            $table->timestampTz('attestation_checked_at');
            $table->jsonb('result');
            $table->timestampTz('created_at')->nullable();
        });

        DB::statement('CREATE INDEX document_attestations_document_id_checked_at_index ON document_attestations (document_id, attestation_checked_at DESC)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_attestations');
    }
};
