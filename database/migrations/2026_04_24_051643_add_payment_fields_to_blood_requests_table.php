<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blood_requests', function (Blueprint $table) {
            $table->decimal('total_price', 12, 2)->default(0);
            $table->string('payment_status')->default('pending');
            $table->text('payment_token')->nullable();
            $table->timestamp('paid_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('blood_requests', function (Blueprint $table) {
            $table->dropColumn([
                'total_price',
                'payment_status',
                'payment_token',
                'paid_at'
            ]);
        });
    }
};