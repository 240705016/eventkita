<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workshops', function (Blueprint $table) {
            $table->string('code', 30)->nullable();
            $table->date('event_date')->nullable();
        });

        $workshops = DB::table('workshops')->orderBy('id')->get();

        foreach ($workshops as $workshop) {
            DB::table('workshops')
                ->where('id', $workshop->id)
                ->update([
                    'code' => 'WKS-' . str_pad($workshop->id, 3, '0', STR_PAD_LEFT),
                    'event_date' => $workshop->date,
                ]);
        }

        Schema::table('workshops', function (Blueprint $table) {
            $table->unique('code');
        });
    }

    public function down(): void
    {
        Schema::table('workshops', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn(['code', 'event_date']);
        });
    }
};