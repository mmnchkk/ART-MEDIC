<?php

use App\Models\Contact;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('booking_url', 500)->nullable()->after('dgis_api_key');
        });

        DB::table('contacts')
            ->whereNull('booking_url')
            ->update(['booking_url' => Contact::DEFAULT_BOOKING_URL]);
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn('booking_url');
        });
    }
};
