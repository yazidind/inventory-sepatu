<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table): void {
            $table->string('minio_object_url')->nullable();
            $table->string('minio_object_key')->nullable();
            $table->string('document_name')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table): void {
            $table->dropColumn(['minio_object_url', 'minio_object_key', 'document_name']);
        });
    }
};
