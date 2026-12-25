
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracks', function (Blueprint $table) {
            $table->id();
            $table->uuid('mbid')->nullable()->unique();
            $table->string('name');
            $table->string('artist_name');
            $table->uuid('artist_mbid')->nullable();
            $table->string('album_name')->nullable();
            $table->uuid('release_mbid')->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracks');
    }
};
