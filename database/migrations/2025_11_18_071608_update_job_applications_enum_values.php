<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateJobApplicationsEnumValues extends Migration
{
    public function up()
    {
        Schema::table('job_applications', function (Blueprint $table) {
            // Updated ENUM for status
            $table->enum('status', [
                'pending',
                'review',
                'submitted',
                'interview',
                'hired',
                'placed',
                'rejected',
                'rejected_by_candidate'
            ])->default('pending')->change();

            // Updated ENUM for candidate_decision
            $table->enum('candidate_decision', [
                'pending',
                'accepted',
                'rejected'
            ])->default('pending')->change();
        });
    }

    public function down()
    {
        Schema::table('job_applications', function (Blueprint $table) {
            // Restore original enum values (your current ones)
            $table->enum('status', [
                'pending',
                'review',
                'hired',
                'rejected',
                'submitted',
                'interview'
            ])->default('pending')->change();

            $table->enum('candidate_decision', [
                'pending',
                'rejected'
            ])->default('pending')->change();
        });
    }
}
