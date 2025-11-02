<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
        Schema::create('spks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_surat');
            $table->text('detail')->nullable();
            $table->enum('status', ['draft', 'cashier', 'operator', 'finishing', 'selesai'])->default('draft');
            $table->string('divisi')->nullable();
            $table->string('nama_cashier')->nullable();
            $table->string('nama_operator')->nullable();
            $table->string('mesin')->nullable();
            $table->string('nama_finishing')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spks');
    }
};
