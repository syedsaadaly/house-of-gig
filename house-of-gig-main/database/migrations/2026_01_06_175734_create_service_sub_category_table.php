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
        Schema::create('service_sub_category', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('sub_category_id')
                ->constrained('vendor_subcategories')
                ->cascadeOnDelete();

            $table->unique(['service_id', 'sub_category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_sub_category');
    }
};
