<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applicantdatas', function (Blueprint $table): void {
            if (! Schema::hasColumn('applicantdatas', 'recruitment_status')) {
                $table->string('recruitment_status', 30)->default('applied')->after('status')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('applicantdatas', function (Blueprint $table): void {
            if (Schema::hasColumn('applicantdatas', 'recruitment_status')) {
                $table->dropColumn('recruitment_status');
            }
        });
    }
};
