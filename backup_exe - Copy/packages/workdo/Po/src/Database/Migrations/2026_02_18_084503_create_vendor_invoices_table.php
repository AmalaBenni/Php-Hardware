<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vendor_invoices', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('po_id');
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('company_id')->nullable();

$table->string('invoice_no', 100)->unique();
            $table->date('invoice_date');

            $table->enum('gst_type', ['IGST', 'CGST_SGST'])->default('CGST_SGST');
            $table->decimal('gst_percent', 8, 2)->default(18);

            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('cgst_total', 15, 2)->default(0);
            $table->decimal('sgst_total', 15, 2)->default(0);
            $table->decimal('igst_total', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);

            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_invoices');
    }
};
