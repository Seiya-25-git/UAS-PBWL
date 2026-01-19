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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
                $table->string('transaction_code')->unique();

                $table->foreignId('customer_id')
                    ->constrained('customers')
                    ->cascadeOnDelete();

                $table->foreignId('service_id')
                    ->constrained('services')
                    ->cascadeOnDelete();

                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->decimal('quantity', 8, 2);
                $table->decimal('total_price', 12, 2);

                $table->enum('status', ['pending', 'process', 'done', 'taken'])
                    ->default('pending');

                $table->date('order_date');
                $table->date('finish_date')->nullable();
                $table->text('notes')->nullable();

                $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
