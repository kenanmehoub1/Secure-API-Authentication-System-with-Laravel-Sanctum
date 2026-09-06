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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 50);
            $table->string('email', 255)->unique();
            $table->string('password');
          /*    $table->string('profile_photo')->nullable()->unique();
            $table->string('phone_number')->unique(); */
            $table->boolean('email_verified')->default(false);
               $table->boolean('terms_accepted')->default(false);
                $table->string('email_verification_code', 100)->nullable();




                $table->timestamps();
            });
        }

        /**
        * Reverse the migrations.
        */
        public function down(): void
        {
            Schema::dropIfExists('users');
        }
    };