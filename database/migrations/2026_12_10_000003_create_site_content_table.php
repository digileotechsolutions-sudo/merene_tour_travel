<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_content', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('kind');
            $table->string('title', 160);
            $table->text('body');
            $table->string('mime')->nullable();
            $table->binary('media')->nullable();
            $table->string('storage_path')->nullable();
        });

        DB::statement("CREATE UNIQUE INDEX one_poster ON site_content(kind) WHERE kind = 'poster'");
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS one_poster');
        Schema::dropIfExists('site_content');
    }
};
