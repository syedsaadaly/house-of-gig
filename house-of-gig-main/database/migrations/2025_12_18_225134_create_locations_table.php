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
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('city', 128);
            $table->enum('state', [
                'AB','AK','AL','AR','AZ','BC','CA','CO','CT','DE',
                'FL','GA','HI','IA','ID','IL','IN','KS','KY','LA',
                'MA','MB','MD','ME','MI','MN','MO','MS','MT','NB',
                'NC','ND','NE','NH','NJ','NL','NM','NS','NT','NU',
                'NV','NY','OH','OK','ON','OR','PA','PE','QC','RI',
                'SC','SD','SK','TN','TX','UT','VA','VT','WA','WI',
                'WV','WY','YT'
            ]);
            $table->enum('country', ['US', 'CA']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
