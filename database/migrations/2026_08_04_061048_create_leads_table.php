<?php

use App\Enums\LeadStatus;
use App\Models\Lead;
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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name', Lead::NAME_MAX_LENGTH);
            $table->string('email', Lead::EMAIL_MAX_LENGTH)->unique();
            $table->string('phone', Lead::PHONE_MAX_LENGTH);
            $table->enum('status', LeadStatus::values())->default(LeadStatus::default()->value);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
