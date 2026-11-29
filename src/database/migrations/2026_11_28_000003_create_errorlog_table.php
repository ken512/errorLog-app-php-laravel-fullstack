<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

  public function up(): void
  {
    Schema::create('errorlogs', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->constrained("users");
      $table->dateTime('created_at');
      $table->dateTime('updated_at');
      $table->string('title', 255);
      $table->enum('resolution_status', ['RESOLVED', 'UNRESOLVED'])->default('UNRESOLVED');
      $table->string('os', 50);
      $table->string('framework_version', 100);
      $table->string('framework', 100);
      $table->text('solution')->nullable();
      $table->text('cause')->nullable();
      $table->text('error_message')->nullable();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('errorlogs');
  }
};
