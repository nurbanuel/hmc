<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 120);
            $table->string('institution', 180);
            $table->string('job_title', 120)->default('');
            $table->string('email', 190);
            $table->string('phone', 30);
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('subject', 200);
            $table->text('message');
            $table->string('status', 20)->default('new');
            $table->boolean('is_read')->default(false);
            $table->timestamp('kvkk_accepted_at');
            $table->timestamps();
        });

        Schema::create('subscription_requests', function (Blueprint $table) {
            $table->id();
            $table->string('institution', 180);
            $table->string('institution_type', 60);
            $table->string('contact_name', 120);
            $table->string('job_title', 120);
            $table->string('email', 190);
            $table->string('phone', 30);
            $table->unsignedSmallInteger('user_count')->default(1);
            $table->string('plan', 20)->default('yearly');
            $table->text('message')->nullable();
            $table->string('status', 20)->default('new');
            $table->boolean('is_read')->default(false);
            $table->timestamp('kvkk_accepted_at');
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 120);
            $table->string('email', 190);
            $table->string('phone', 30)->default('');
            $table->string('subject', 200);
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamp('kvkk_accepted_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('subscription_requests');
        Schema::dropIfExists('service_requests');
    }
};
