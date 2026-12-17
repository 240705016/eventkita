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
    Schema::create('registration_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('registration_id')->constrained()->cascadeOnDelete();
        $table->foreignId('workshop_id')->constrained()->cascadeOnDelete();
        $table->decimal('price', 12, 2);
        $table->string('attendance_status')->default('belum_hadir');
        $table->timestamps();

        $table->unique(['registration_id', 'workshop_id']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_details');
    }
};
