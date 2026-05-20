<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('email');
            $table->string('skin_type')->nullable()->after('role');
            $table->string('personal_color')->nullable()->after('skin_type');
            $table->string('age_group')->nullable()->after('personal_color');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'skin_type', 'personal_color', 'age_group']);
        });
    }
};