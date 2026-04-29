<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('zip', 20)->nullable();
            $table->string('country')->nullable()->default('Česká republika');
            $table->string('ico', 20)->nullable();
            $table->string('dic', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('bank_account')->nullable();
            $table->string('iban')->nullable();
            $table->string('swift', 20)->nullable();
            $table->text('register_info')->nullable();
            $table->string('invoice_number_prefix', 10)->default('');
            $table->timestamps();
        });

        \DB::table('settings')->insert([
            'id' => 1,
            'name' => 'Jméno Příjmení',
            'country' => 'Česká republika',
            'invoice_number_prefix' => date('Y'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
