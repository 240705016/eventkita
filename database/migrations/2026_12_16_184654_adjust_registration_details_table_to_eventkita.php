<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registration_details', function (Blueprint $table) {
            $table->string('attendance_status')
                ->default('terdaftar')
                ->change();

            $table->decimal('price', 12, 2)
                ->default(0)
                ->change();
        });
    }

    public function down(): void
    {
        //
    }
};