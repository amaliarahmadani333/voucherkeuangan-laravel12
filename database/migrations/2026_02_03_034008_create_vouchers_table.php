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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
        Schema::create('vouchers', function (Blueprint $table) {
    $table->id();
    $table->string('voucher_no')->unique();     // nomor otomatis
    $table->date('voucher_date');
    $table->enum('type', ['income', 'expense']);
    $table->string('coa_code')->nullable();     // sementara string dulu
    $table->decimal('amount', 15, 2);
    $table->text('description')->nullable();
    $table->foreignId('created_by')->constrained('users');
    $table->enum('status', ['pending','approved','rejected'])->default('pending');
    $table->timestamp('approved_at')->nullable();
    $table->foreignId('approved_by')->nullable()->constrained('users');
    $table->text('reject_reason')->nullable();
    $table->timestamps();
});

    }
};
