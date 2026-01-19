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
        Schema::create('counselor_list', function (Blueprint $table) {
            $table->id();
            $table->string('provider_name')->nullable();
            $table->string('name_of_firm')->nullable();
            $table->string('address')->nullable();
            $table->integer('telephone_number')->nullable();
            $table->string('email_address')->nullable();
            $table->string('vrtwc_specialty')->nullable();
            $table->string('languages')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('counselor_list');
    }
};
