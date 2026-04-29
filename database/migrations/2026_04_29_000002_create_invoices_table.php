<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('number', 30)->unique();
            $table->date('issue_date');
            $table->date('taxable_date');
            $table->date('due_date');
            $table->string('payment_method', 30)->default('bankovní převod');
            $table->string('variable_symbol', 30)->nullable();
            $table->decimal('total', 12, 2)->default(0);
            $table->text('note')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
