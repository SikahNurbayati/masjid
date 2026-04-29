<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public function up(): void
	{
		Schema::create('donations', function (Blueprint $table) {
			$table->id();
			$table->string('full_name');
			$table->string('phone');
			$table->string('address')->nullable();
			$table->enum('category', ['infaq','construction','orphans']);
			$table->string('payment_method');
			$table->string('receipt_path')->nullable();
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('donations');
	}
};


