<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('errorlog_tags', function (Blueprint $table) {
      $table->id();
      $table->foreignId('errorlog_id')->constrained('errorlogs');
      $table->foreignId('tag_id')->constrained('tags');
      $table->unique(['errorlog_id', 'tag_id']);
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('errorlog_tags');
  }
};