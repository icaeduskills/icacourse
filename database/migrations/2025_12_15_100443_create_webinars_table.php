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
        Schema::create('webinars', function (Blueprint $table) {
            $table->id();
            $table->string("full_name",100);
            $table->string("mobile_number",20)->nullable();
            $table->string("email_address",100)->nullable();
            $table->string("state_id",100)->nullable();
            $table->string("city",100)->nullable();
            $table->string("pincode",20)->nullable();
            $table->string("lead_type",100)->nullable();
            $table->string("utm_source",100)->nullable();
            $table->string("utm_campaign",100)->nullable();
            $table->text("utm_device")->nullable();
            $table->text("utm_adgroup")->nullable();
            $table->text("utm_content")->nullable();
            $table->text("utm_adset")->nullable();
            $table->text('ref_code')->nullable();
            $table->text('source_url')->nullable();
            $table->integer('amount');
            $table->string('order_id');
            $table->string('payment_id')->nullable();
            $table->string('payment_mode')->nullable();
            $table->enum('status', ['success','pending', 'failed'])->default('pending');
            $table->text("gateway_response")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webinars');
    }
};
