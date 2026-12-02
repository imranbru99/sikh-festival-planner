<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gurpurab_plans', function (Blueprint $table) {
            $table->id();
            $table->string('gurpurab_name');
            $table->date('falls_on')->nullable();
            $table->string('gurdwara_name');
            $table->boolean('nagar_kirtan')->default(false);
            $table->string('langar_menu');
            $table->unsignedInteger('sevadars_needed')->default(0);
            $table->text('plan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gurpurab_plans');
    }
};
