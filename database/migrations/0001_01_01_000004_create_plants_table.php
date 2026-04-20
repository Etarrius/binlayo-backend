<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Lumilikha ng plants table para sa pag-track ng mga impormasyon ng halaman
     * - name: Pangalan ng halaman
     * - variety: Uri o variety ng halaman
     * - notes: Mga obserbasyon o notes tungkol sa halaman
     * - date_planted: Araw ng pagtatanim
     * - estimated_count: Inaasahang bilang ng ani/harvest
     * - batch_name: Batch identifier para sa mga grupo ng halaman
     */
    public function up(): void
    {
        Schema::create('plants', function (Blueprint $table) {
            // Primary key - Auto increment ID
            $table->id();
            
            // Pangalan ng halaman - required field
            $table->string('name');
            
            // Variety o uri ng halaman - tulad ng 'Tomato - San Marzano'
            $table->string('variety')->nullable();
            
            // Mga notes o observations tungkol sa halaman
            $table->text('notes')->nullable();
            
            // Araw ng pagtatanim ng halaman
            $table->date('date_planted')->nullable();
            
            // Inaasahang bilang ng harvest
            $table->integer('estimated_count')->nullable();
            
            // Batch name para sa pag-group ng mga halaman
            $table->string('batch_name')->nullable();
            
            // Automatic timestamps - created_at at updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Inaalis ang plants table kapag nag-rollback ng migration
     */
    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};
