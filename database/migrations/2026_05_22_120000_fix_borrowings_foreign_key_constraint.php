<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations - fix the foreign key constraint to point to members table
     */
    public function up(): void
    {
        // Drop all existing foreign keys from user_id column
        DB::statement('ALTER TABLE borrowings DROP FOREIGN KEY fk_user');
        
        // Re-create the correct foreign key pointing to members table
        DB::statement('ALTER TABLE borrowings ADD CONSTRAINT fk_borrowings_user_id_members 
                      FOREIGN KEY (user_id) REFERENCES members(id) ON DELETE CASCADE');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE borrowings DROP FOREIGN KEY fk_borrowings_user_id_members');
        
        DB::statement('ALTER TABLE borrowings ADD CONSTRAINT fk_user 
                      FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE');
    }
};
