<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendor_invoices', function (Blueprint $table) {

            // ✅ add status if not exists
            if (!Schema::hasColumn('vendor_invoices', 'status')) {
                $table->string('status', 20)->default('Draft')->after('grand_total');
            }

            // ✅ add sent_at if not exists
            if (!Schema::hasColumn('vendor_invoices', 'sent_at')) {
                $table->timestamp('sent_at')->nullable()->after('status');
            }

            // ✅ remove notes if exists
            if (Schema::hasColumn('vendor_invoices', 'notes')) {
                $table->dropColumn('notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('vendor_invoices', function (Blueprint $table) {
            if (Schema::hasColumn('vendor_invoices', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('vendor_invoices', 'sent_at')) {
                $table->dropColumn('sent_at');
            }
            // we won't restore notes in down (optional)
        });
    }
};
