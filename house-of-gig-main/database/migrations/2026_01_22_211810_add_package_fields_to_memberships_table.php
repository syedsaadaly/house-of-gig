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
        Schema::table('memberships', function (Blueprint $table) {
            $table->string('package_type')->nullable()->after('user_type');
            $table->integer('vendor_listings_count')->nullable()->after('package_type');
            $table->string('photos_allowed')->nullable()->after('vendor_listings_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('memberships', function (Blueprint $table) {
            $table->dropColumn(['package_type', 'vendor_listings_count', 'photos_allowed']);
        });
    }
};
