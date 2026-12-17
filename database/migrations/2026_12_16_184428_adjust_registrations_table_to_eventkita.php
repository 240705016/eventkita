<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->date('registration_date')->nullable();
            $table->text('notes')->nullable();
        });

        // Memindahkan tanggal lama ke kolom baru
        DB::table('registrations')->update([
            'registration_date' => DB::raw('DATE(registered_at)')
        ]);

        // Kolom lama dibuat opsional agar tidak menghalangi penyimpanan
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('registration_code')->nullable()->change();
            $table->dateTime('registered_at')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn(['registration_date', 'notes']);
        });
    }
};