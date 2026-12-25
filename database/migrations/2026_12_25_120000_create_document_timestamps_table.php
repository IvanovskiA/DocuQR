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
        Schema::create('document_timestamps', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('document_id')->unique()->constrained('documents')->cascadeOnDelete();
            $table->char('sha256_hash', 64);
            $table->string('tsr_storage_key', 512);
            $table->string('cert_chain_storage_key', 512);
            $table->string('tsa_url', 512);
            $table->timestampTz('tsa_timestamp');
            $table->string('status', 32);
            $table->timestampTz('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_timestamps');
    }
};
