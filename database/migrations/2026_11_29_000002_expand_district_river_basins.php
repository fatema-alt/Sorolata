<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('districts', function (Blueprint $table): void {
            $table->text('river_basin')->nullable()->change();
            $table->text('river_basin_bn')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Keep the wider columns to avoid truncating saved descriptions.
    }
};