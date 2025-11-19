<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('job_applications', function (Blueprint $table) {
            // Add new decision field
            $table->enum('candidate_decision', ['pending', 'accepted', 'rejected'])
                  ->default('pending')
                  ->after('status');
        });
    }

    public function down()
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropColumn('candidate_decision');
        });
    }
};
