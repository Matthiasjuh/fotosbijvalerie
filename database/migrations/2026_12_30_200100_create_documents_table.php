<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Offertes en facturen. Regels staan als JSON op het document.
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('type');                 // offerte | factuur
            $table->string('number')->unique();     // O2027-001 / F2027-001
            $table->string('status')->default('concept');
            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->text('customer_address')->nullable();
            $table->date('date');
            $table->date('due_date')->nullable();   // vervaldatum (factuur) of geldig tot (offerte)
            $table->json('lines');
            $table->unsignedTinyInteger('vat_rate')->default(0); // 0 = kleineondernemersregeling
            $table->text('notes')->nullable();
            $table->foreignId('quote_id')->nullable()->constrained('documents')->nullOnDelete();
            $table->foreignId('inquiry_id')->nullable()->constrained('inquiries')->nullOnDelete();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
