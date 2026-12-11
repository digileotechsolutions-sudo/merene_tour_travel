<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_requests', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->string('name', 100);
            $table->string('email', 254);
            $table->string('country_of_interest', 100);
            $table->string('help_needed', 600);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_requests');
    }
};
