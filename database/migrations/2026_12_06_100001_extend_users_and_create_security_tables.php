<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('job_title_ar', 160)->nullable()->after('password');
            $table->string('job_title_en', 160)->nullable()->after('job_title_ar');
            $table->string('job_title_fr', 160)->nullable()->after('job_title_en');
            $table->boolean('is_active')->default(true)->after('job_title_fr');
            $table->boolean('mfa_enabled')->default(false)->after('is_active');
            $table->timestamp('last_login_at')->nullable()->after('mfa_enabled');
            $table->timestamp('password_changed_at')->nullable()->after('last_login_at');
            $table->softDeletes();
        });

        Schema::create('user_mfa_secrets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->text('totp_secret_encrypted');
            $table->text('recovery_codes_encrypted')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 64)->unique();
            $table->string('name_ar', 120);
            $table->string('name_en', 120);
            $table->string('name_fr', 120);
            $table->string('description', 255)->nullable();
            $table->boolean('is_system')->default(true);
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('module', 48)->index();
            $table->string('name_ar', 140);
            $table->string('name_en', 140);
            $table->string('name_fr', 140);
            $table->timestamps();
        });

        Schema::create('role_permission', function (Blueprint $table): void {
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->primary(['role_id', 'permission_id']);
        });

        Schema::create('user_role', function (Blueprint $table): void {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->primary(['user_id', 'role_id']);
        });

        Schema::create('login_attempts', function (Blueprint $table): void {
            $table->id();
            $table->string('email', 190);
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->boolean('succeeded')->default(false);
            $table->string('failure_reason', 120)->nullable();
            $table->timestamp('attempted_at')->useCurrent();

            $table->index(['email', 'attempted_at']);
            $table->index(['ip_address', 'attempted_at']);
        });

        Schema::create('audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_role_snapshot', 120)->nullable();
            $table->string('action', 80)->index();
            $table->string('auditable_type', 160)->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['auditable_type', 'auditable_id']);
            $table->index(['actor_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('login_attempts');
        Schema::dropIfExists('user_role');
        Schema::dropIfExists('role_permission');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('user_mfa_secrets');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'job_title_ar',
                'job_title_en',
                'job_title_fr',
                'is_active',
                'mfa_enabled',
                'last_login_at',
                'password_changed_at',
                'deleted_at',
            ]);
        });
    }
};
