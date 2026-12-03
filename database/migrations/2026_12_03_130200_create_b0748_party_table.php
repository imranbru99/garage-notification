<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0748_party', function (Blueprint $table) {
            $table->id();
            $table->string('account_name');
            $table->string('contact_name');
            $table->date('due_on')->nullable();
            $table->string('location_name');
            $table->boolean('approved_flag')->default(false);
            $table->text('condition_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0748_party');
    }
};
