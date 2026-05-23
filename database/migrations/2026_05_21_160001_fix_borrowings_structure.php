<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add new columns to borrowings
        Schema::table('borrowings', function (Blueprint $table) {
            // Add borrowed_at, due_date, returned_at, fine_amount columns if they don't exist
            if (!Schema::hasColumn('borrowings', 'borrowed_at')) {
                $table->timestamp('borrowed_at')->nullable()->after('book_id');
            }
            if (!Schema::hasColumn('borrowings', 'due_date')) {
                $table->timestamp('due_date')->nullable()->after('borrowed_at');
            }
            if (!Schema::hasColumn('borrowings', 'returned_at')) {
                $table->timestamp('returned_at')->nullable()->after('return_date');
            }
            if (!Schema::hasColumn('borrowings', 'fine_amount')) {
                $table->integer('fine_amount')->default(0)->after('status');
            }
        });

        // Update borrowed_at from borrow_date if borrow_date exists
        if (Schema::hasColumn('borrowings', 'borrow_date')) {
            DB::statement('UPDATE borrowings SET borrowed_at = borrow_date WHERE borrowed_at IS NULL AND borrow_date IS NOT NULL');
        }

        // Update returned_at from return_date if return_date exists
        if (Schema::hasColumn('borrowings', 'return_date')) {
            DB::statement('UPDATE borrowings SET returned_at = return_date WHERE returned_at IS NULL AND return_date IS NOT NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            if (Schema::hasColumn('borrowings', 'borrowed_at')) {
                $table->dropColumn('borrowed_at');
            }
            if (Schema::hasColumn('borrowings', 'due_date')) {
                $table->dropColumn('due_date');
            }
            if (Schema::hasColumn('borrowings', 'returned_at')) {
                $table->dropColumn('returned_at');
            }
            if (Schema::hasColumn('borrowings', 'fine_amount')) {
                $table->dropColumn('fine_amount');
            }
        });
    }
};
