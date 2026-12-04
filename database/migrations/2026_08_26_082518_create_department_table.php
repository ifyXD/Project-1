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
        Schema::create('department', function (Blueprint $table) {
            $table->id();
            $table->string('department_code', 30)->unique();
            $table->string('department_name', 150);
            $table->enum('department_type', ['College', 'Department', 'Office']);
            $table->string('code', 30)->unique();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('department_head', 150)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('contact_number', 30)->nullable();
            $table->string('location', 255)->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('department');
    }
};
