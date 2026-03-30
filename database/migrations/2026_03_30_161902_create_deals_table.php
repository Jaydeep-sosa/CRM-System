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
        Schema::create('deals', function (Blueprint $table) {
            $table->id('deal_id');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('stage')->default('new');
            $table->date('expected_close_date')->nullable();
            $table->foreignId('assigned_to')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deals');
    }
};
