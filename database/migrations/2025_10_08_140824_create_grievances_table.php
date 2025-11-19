<?php

use Illuminate\Database\Migrations\Migration; use 
Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema; 
return new class extends Migration {
    public function up(): void { Schema::create('grievances', function (Blueprint 
        $table) {
            $table->bigIncrements('id');
            // Who raised it (candidate)
            $table->unsignedBigInteger('user_id');
            // Which admin last handled it (optional)
            $table->unsignedBigInteger('admin_id')->nullable(); 
            $table->string('subject', 200); $table->text('message');
            // Status & priority
            $table->enum('status', 
            ['open','in_progress','resolved','closed'])->default('open'); 
            $table->enum('priority', 
            ['low','normal','high','urgent'])->default('normal');
            // Optional attachments (array of paths/metadata)
            $table->json('attachments')->nullable();
            // Admin’s latest response back to candidate
            $table->text('response_message')->nullable();
            // Timeline helpers
            $table->timestamp('responded_at')->nullable(); 
            $table->timestamp('resolved_at')->nullable(); 
            $table->timestamp('last_activity_at')->nullable(); 
            $table->timestamps();
            // Indexes
            $table->index('status'); $table->index(['user_id','status']); 
            $table->index('last_activity_at');
            // Foreign keys (adjust if your users table is named differently)
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade'); 
            $table->foreign('admin_id')->references('id')->on('users')->nullOnDelete();
        });
    }
    public function down(): void { Schema::dropIfExists('grievances');
    }
};
