<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('location')->nullable()->after('content');
            $table->decimal('salary', 12, 2)->nullable()->after('location');
            $table->string('schedule')->nullable()->after('salary');
            $table->string('contract_period')->nullable()->after('schedule');
            $table->string('position_extension')->nullable()->after('contract_period');
            $table->string('employee_type')->nullable()->after('position_extension');
            $table->text('eligibility')->nullable()->after('employee_type');
            $table->string('language_need')->nullable()->after('eligibility');
            $table->text('minimum_qualification')->nullable()->after('language_need');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn([
                'location','salary','schedule','contract_period','position_extension',
                'employee_type','eligibility','language_need','minimum_qualification'
            ]);
        });
    }
};
