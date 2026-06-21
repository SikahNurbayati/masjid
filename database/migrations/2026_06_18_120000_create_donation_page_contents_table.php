<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('page_title')->nullable();
            $table->string('intro_kicker')->nullable();
            $table->string('intro_title')->nullable();
            $table->text('intro_lead')->nullable();
            $table->string('intro_mini_payment_label')->nullable();
            $table->string('intro_mini_payment_value')->nullable();
            $table->string('intro_mini_confirm_label')->nullable();
            $table->string('intro_mini_confirm_value')->nullable();
            $table->string('form_kicker')->nullable();
            $table->string('form_title')->nullable();
            $table->string('payment_section_kicker')->nullable();
            $table->string('payment_section_title')->nullable();
            $table->json('categories')->nullable();
            $table->json('payment_methods')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_page_contents');
    }
};
