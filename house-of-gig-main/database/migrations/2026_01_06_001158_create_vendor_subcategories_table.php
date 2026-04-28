<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vendor_subcategories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_category_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('name');
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }
    
    public function down(): void {
        Schema::dropIfExists('vendor_subcategories');
    }
};

