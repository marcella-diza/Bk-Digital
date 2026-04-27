<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // database/migrations/xxxx_create_keluhans_table.php
Schema::create('keluhans', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('title');
    $table->string('category');
    $table->date('incident_date')->nullable();
    $table->text('description');
    $table->string('evidence')->nullable();  // path foto
    $table->boolean('is_anonymous')->default(false);
    $table->string('status')->default('Baru');
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('keluhans');
    }
};