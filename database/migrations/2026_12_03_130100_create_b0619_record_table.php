<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0619_record', function (Blueprint $table) {
            $table->id();
            $table->string('control_name');
            $table->string('rule_ref');
            $table->unsignedInteger('finding_count')->default(0);
            $table->string('priority_band');
            $table->dateTime('window_end')->nullable();
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0619_record');
    }
};
