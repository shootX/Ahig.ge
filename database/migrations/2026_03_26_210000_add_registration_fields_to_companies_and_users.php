<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('legal_name')->nullable()->after('name');
            $table->string('identification_code', 32)->nullable()->unique()->after('legal_name');
            $table->string('brand_name')->nullable()->after('identification_code');
            $table->string('legal_address', 512)->nullable()->after('brand_name');
            $table->string('phone', 32)->nullable()->after('legal_address');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('contact_email')->nullable()->after('email');
            $table->unique('contact_email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['contact_email']);
            $table->dropColumn('contact_email');
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->dropUnique(['identification_code']);
            $table->dropColumn(['legal_name', 'identification_code', 'brand_name', 'legal_address', 'phone']);
        });
    }
};
