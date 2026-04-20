<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Nag-alter ng users table para sundan ang schema requirement:
     * - Nagdadagdag ng 'first_name' column (para sa unang pangalan)
     * - Nagdadagdag ng 'last_name' column (para sa apelyido)
     * - Nagdadagdag ng 'role' enum column (farmer, developer)
     * - Inaalis ang 'email_verified_at' at 'remember_token' columns
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Nagdadagdag ng 'first_name' column kung wala pa
            if (!Schema::hasColumn('users', 'first_name')) {
                $table->string('first_name')->after('id')->nullable();
            }
            
            // Nagdadagdag ng 'last_name' column kung wala pa
            if (!Schema::hasColumn('users', 'last_name')) {
                $table->string('last_name')->after('first_name')->nullable();
            }
            
            // Nagdadagdag ng 'role' column kung wala pa
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['farmer', 'developer'])->default('developer')->after('last_name');
            }
            
            // Inaalis ang 'email_verified_at' kung nandoon pa
            if (Schema::hasColumn('users', 'email_verified_at')) {
                $table->dropColumn('email_verified_at');
            }
            
            // Inaalis ang 'remember_token' kung nandoon pa
            if (Schema::hasColumn('users', 'remember_token')) {
                $table->dropColumn('remember_token');
            }
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Ibabalik ang users table sa original na estado
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Ibabalik ang 'first_name' sa 'name'
            $table->renameColumn('first_name', 'name');
            
            // Tinatanggal ang 'last_name'
            $table->dropColumn('last_name');
            
            // Tinatanggal ang 'role'
            $table->dropColumn('role');
            
            // Idinidagdag pabalik ang 'email_verified_at'
            $table->timestamp('email_verified_at')->nullable()->after('email');
            
            // Idinidagdag pabalik ang 'remember_token'
            $table->rememberToken();
        });
    }
};
