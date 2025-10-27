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
		Schema::create('queue_items', function (Blueprint $table) {
			$table->id();
			$table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
			$table->foreignId('track_id')->constrained('tracks')->cascadeOnDelete();
			$table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
			$table->unsignedInteger('position')->index();
			$table->boolean('played')->default(false);
			$table->timestamps();
			$table->unique(['room_id','position']);
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('queue_items');
	}
};
