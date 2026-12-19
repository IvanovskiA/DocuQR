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
        Schema::create('documents', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('token', 64)->nullable()->unique();
            $table->string('original_name', 255);
            $table->string('mime_type', 127);
            $table->unsignedBigInteger('size_bytes');
            $table->string('storage_disk', 32)->default('s3');
            $table->string('storage_key', 512);
            $table->char('sha256_hash', 64);
            $table->boolean('integrity_ok')->nullable();
            $table->timestampTz('integrity_checked_at')->nullable();
            $table->timestampsTz();
        });

        DB::statement('CREATE INDEX documents_user_id_created_at_index ON documents (user_id, created_at DESC)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
