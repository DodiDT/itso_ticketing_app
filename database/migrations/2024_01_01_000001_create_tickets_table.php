<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique();
            $table->string('channel'); // telegram, whatsapp, email, phone, web
            $table->string('product')->nullable();
            $table->string('category')->nullable();
            $table->string('biller')->nullable();
            $table->string('transaction_type')->nullable();
            $table->string('pemohon'); // requester name
            $table->string('lembaga'); // organization
            $table->text('permasalahan'); // problem description
            $table->string('priority')->default('low'); // low, medium, high, critical
            $table->string('status')->default('open'); // open, assigned, on_progress, pending, resolved
            $table->unsignedBigInteger('assigned_to')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            // Indexes for better query performance
            $table->index('status');
            $table->index('priority');
            $table->index('channel');
            $table->index('assigned_to');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
