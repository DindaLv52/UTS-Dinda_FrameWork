<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('commissions', function (Blueprint $table) {
            $table->unsignedBigInteger('artist_id')->after('id');
            $table->unsignedBigInteger('art_style_id')->after('artist_id');

            $table->foreign('artist_id')->references('id')->on('artists')->onDelete('cascade');
            $table->foreign('art_style_id')->references('id')->on('art_styles')->onDelete('cascade');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('payment_method_id')->nullable()->after('revision_id');
            $table->foreign('payment_method_id')->references('id')->on('payment_methods')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('commissions', function (Blueprint $table) {
            $table->dropForeign(['artist_id']);
            $table->dropForeign(['art_style_id']);
            $table->dropColumn(['artist_id', 'art_style_id']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['payment_method_id']);
            $table->dropColumn('payment_method_id');
        });
    }
};
