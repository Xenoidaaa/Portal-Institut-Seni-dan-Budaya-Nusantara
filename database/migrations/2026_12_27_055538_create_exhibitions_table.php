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
        Schema::create('exhibitions', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 180)->unique();
            $table->string('status', 20)->default('akan_datang')->index();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('opening_hours', 100)->nullable();
            $table->string('location', 150);
            $table->string('curator', 100)->nullable();
            $table->string('ticket_info', 100)->nullable();
            $table->text('description');
            $table->string('poster_path', 255)->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exhibitions');
    }
};
