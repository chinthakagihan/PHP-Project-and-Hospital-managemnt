<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_status', function (Blueprint $table) {

            $table->id();

            /*
             * IMPORTANT:
             * This assumes Patient_ID in your patient table
             * is VARCHAR/string.
             */
            $table->string('Patient_ID');

            $table->string('Status', 50);

            $table->timestamps();

            $table->index('Patient_ID');
            $table->index('Status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_status');
    }
};