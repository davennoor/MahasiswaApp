<?php

use App\Models\DataFakultas;
use App\Models\DataProgramStudi;
use App\Models\User;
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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('NamaLengkap');
            $table->foreignId('data_fakultas_id')->constrained();
            $table->string('NamaFakultas');
            $table->foreignId('data_program_studi_id')->constrained();
            $table->string('NamaProgramStudi');
            $table->enum('Status',['pending','lunas']);
            $table->integer('HargaBayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
