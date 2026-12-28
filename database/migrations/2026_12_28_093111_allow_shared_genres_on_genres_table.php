<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $sqlite = DB::getDriverName() === 'sqlite';

        Schema::table('genres', function (Blueprint $table) use ($sqlite): void {
            $table->unsignedBigInteger('user_id')->nullable()->change();

            if ($sqlite) {
                $table->string('name', 100)->collation('NOCASE')->change();
            }
        });

        // The existing (user_id, name) unique index allows repeated NULL owners.
        Schema::table('genres', function (Blueprint $table) use ($sqlite): void {
            $name = $table->string('default_name', 100)->nullable()
                ->virtualAs('case when user_id is null then name end');

            if ($sqlite) {
                $name->collation('NOCASE');
            }

            $table->unique('default_name');
        });
    }

    public function down(): void
    {
        if (DB::table('genres')->whereNull('user_id')->exists()) {
            throw new RuntimeException('Shared genres must be resolved before restoring mandatory ownership.');
        }

        Schema::table('genres', function (Blueprint $table): void {
            $table->dropUnique(['default_name']);
            $table->dropColumn('default_name');
        });

        Schema::table('genres', function (Blueprint $table): void {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();

            if (DB::getDriverName() === 'sqlite') {
                $table->string('name', 100)->collation('BINARY')->change();
            }
        });
    }
};
