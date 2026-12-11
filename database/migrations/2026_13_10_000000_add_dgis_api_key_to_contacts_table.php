<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('dgis_api_key')->nullable()->after('max_url');
        });

        DB::table('contacts')
            ->whereNull('dgis_api_key')
            ->update(['dgis_api_key' => '2596746f-69ca-47f4-b661-215d46b31128']);
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn('dgis_api_key');
        });
    }
};
