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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('commission_id');
            $table->unsignedBigInteger('revision_id')->nullable();
            $table->unsignedBigInteger('archive_id')->nullable();
            $table->decimal('amount', 10, 2);
            $table->enum('method', ['transfer', 'ewallet', 'cash'])->default('transfer');
            $table->enum('status', ['pending', 'paid', 'refunded'])->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            // Relasi antar tabel
            $table->foreign('commission_id')->references('id')->on('commissions')->onDelete('cascade');
            $table->foreign('revision_id')->references('id')->on('revisions')->onDelete('set null');
            $table->foreign('archive_id')->references('id')->on('archives')->onDelete('set null');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
