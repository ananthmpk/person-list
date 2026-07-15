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
        Schema::create('persons', function (Blueprint $table) {
            $table->id();

            // Personal Details
            $table->string('full_name');
            $table->string('father_name')->nullable();
            $table->date('dob')->nullable();
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('gender')->nullable();
            $table->string('marital_status')->nullable();

            // Contact & Address
            $table->string('mobile');
            $table->string('email')->unique();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('pincode')->nullable();

            // Education
            $table->string('qualification')->nullable();
            $table->string('college_name')->nullable();
            $table->year('year_of_passing')->nullable();
            $table->string('percentage')->nullable();

            // Profile & Skills
            $table->string('photo')->nullable(); // stores file path
            $table->string('languages')->nullable();
            $table->string('interests')->nullable();

            $table->string('status')->default('Active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('persons');
    }
};
