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
            
            // Foreign keys: We use these to map the transaction to a specific borrower and book.
            // constrained() automatically references the 'id' column on the related tables.
            // onDelete('restrict') prevents deleting a borrower or book if they have active transactions.
            $table->foreignId('borrower_id')->constrained()->onDelete('restrict');
            $table->foreignId('book_id')->constrained()->onDelete('restrict');
            
            $table->date('borrow_date');
            $table->date('due_date');
            
            // return_date is nullable because a book is not returned immediately upon borrowing.
            $table->date('return_date')->nullable();
            
            // status uses enum because a transaction can only be one of these three states.
            // Enum restricts the database to only allow these specific strings.
            $table->enum('status', ['Borrowed', 'Returned', 'Overdue']);
            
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
