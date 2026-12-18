<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bba_loan_applications', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->integer('profile_id')->nullable();
            $table->string('full_name');
            $table->string('email');
            $table->string('mobile');
            $table->date('date_of_birth');
            $table->string('adhar_number');
            $table->string('pan_number');
            $table->text('address');
            $table->string('guardian_name');
            $table->string('guardian_mobile');
            $table->string('guardian_adhar_number');
            $table->string('guardian_pan_number');
            $table->text('bank_passbook');
            $table->string('loan_scheme');
            $table->string('amount', 100);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bba_loan_applications');
    }
};
