<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applicantdatas', function (Blueprint $table): void {
            if (! Schema::hasColumn('applicantdatas', 'auth_version')) {
                $table->unsignedInteger('auth_version')->default(0)->after('remember_token');
            }
        });
    }

    public function down(): void
    {
        Schema::table('applicantdatas', function (Blueprint $table): void {
            if (Schema::hasColumn('applicantdatas', 'auth_version')) {
                $table->dropColumn('auth_version');
            }
        });
    }
};
