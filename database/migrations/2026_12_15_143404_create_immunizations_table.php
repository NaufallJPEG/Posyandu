<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('immunizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('vaccine_name');
            $table->unsignedInteger('dose_number')->default(1);
            $table->date('administration_date');
            $table->foreignId('officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['diberikan', 'terjadwal', 'tertunda'])->default('diberikan');
            $table->date('next_schedule_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('immunizations');
    }
};
