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
        Schema::create('sms_logs', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('eiin')->nullable();
            $table->timestamp('date_time')->useCurrent();
            $table->string('status', 50)->nullable(); // Sent, Failed, Pending, etc.
            $table->integer('count')->default(1); // Number of messages sent
            $table->integer('length')->nullable(); // Character length of the SMS
            $table->string('type', 50)->nullable(); // Transactional, Promotional, OTP, etc.
            $table->string('mobile', 20)->nullable(); // Recipient phone number
            $table->text('sms_content')->nullable(); // SMS message content
            $table->text('error_message')->nullable(); // Error details if failed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sms_logs');
    }
};
