<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('payments') && ! Schema::hasColumn('payments', 'payment_url')) {
            Schema::table('payments', function (Blueprint $table): void {
                $table->string('payment_url', 500)->nullable()->after('virtual_account');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('payments') && Schema::hasColumn('payments', 'payment_url')) {
            Schema::table('payments', function (Blueprint $table): void {
                $table->dropColumn('payment_url');
            });
        }
    }
};
