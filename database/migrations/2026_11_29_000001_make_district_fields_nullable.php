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
            $table->string('name_bn')->nullable()->change();
            $table->string('division')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Existing districts may have no Bengali name or division.
    }
};
