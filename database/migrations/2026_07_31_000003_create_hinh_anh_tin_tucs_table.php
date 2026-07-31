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
        if (!Schema::hasTable('hinh_anh_tin_tuc')) {
            Schema::create('hinh_anh_tin_tuc', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tin_id')->constrained('tin_tucs')->cascadeOnDelete();
                $table->string('duongdan');
                $table->string('ghi_chu')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hinh_anh_tin_tuc');
    }
};
