<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('admin_notifications')) {
            Schema::create('admin_notifications', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('recipient_scope', 32)->default('all_admins'); // all_admins, role, user, external_email
                $table->string('recipient_target', 190)->nullable();
                $table->string('channel', 24)->default('internal'); // internal, email, both
                $table->string('severity', 24)->default('info'); // info, success, warning, urgent
                $table->string('subject', 220);
                $table->text('body');
                $table->json('read_by_ids')->nullable();
                $table->timestamp('emailed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_notifications');
    }
};
