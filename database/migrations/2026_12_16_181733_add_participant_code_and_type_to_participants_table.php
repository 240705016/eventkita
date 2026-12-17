<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->string('participant_code', 30)->nullable();
            $table->string('type', 20)->default('mahasiswa');
        });

        // Mengisi kode untuk peserta yang sudah tersimpan
        $participants = DB::table('participants')->orderBy('id')->get();

        foreach ($participants as $participant) {
            DB::table('participants')
                ->where('id', $participant->id)
                ->update([
                    'participant_code' => 'PST-' . str_pad($participant->id, 3, '0', STR_PAD_LEFT),
                ]);
        }

        Schema::table('participants', function (Blueprint $table) {
            $table->unique('participant_code');
        });
    }

    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropUnique(['participant_code']);
            $table->dropColumn(['participant_code', 'type']);
        });
    }
};