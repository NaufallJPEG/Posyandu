<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pregnancy_examinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->date('examination_date');
            $table->unsignedInteger('gestational_age')->nullable(); // minggu
            $table->decimal('weight', 5, 2)->nullable();
            $table->string('blood_pressure', 20)->nullable(); // e.g. 120/80
            $table->date('hpht')->nullable(); // hari pertama haid terakhir
            $table->date('estimated_delivery_date')->nullable();
            $table->date('next_visit_date')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pregnancy_examinations');
    }
};
