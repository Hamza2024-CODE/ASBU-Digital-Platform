<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chatbot_qa_items', function (Blueprint $table): void {
            $table->id();
            $table->string('category', 60)->default('general')->index();
            $table->string('keywords_ar', 500)->nullable();
            $table->string('keywords_en', 500)->nullable();
            $table->string('keywords_fr', 500)->nullable();
            $table->string('question_ar', 255);
            $table->string('question_en', 255);
            $table->string('question_fr', 255);
            $table->text('answer_ar');
            $table->text('answer_en');
            $table->text('answer_fr');
            $table->string('action_label_ar', 120)->nullable();
            $table->string('action_label_en', 120)->nullable();
            $table->string('action_label_fr', 120)->nullable();
            $table->string('action_url', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('hit_count')->default(0);
            $table->timestamps();
        });

        Schema::create('chatbot_conversations', function (Blueprint $table): void {
            $table->id();
            $table->string('session_token', 80)->unique();
            $table->string('locale', 5)->default('ar')->index();
            $table->string('visitor_name', 120)->nullable();
            $table->string('visitor_email', 160)->nullable();
            $table->string('visitor_organization', 160)->nullable();
            $table->string('status', 30)->default('bot_active')->index();
            $table->boolean('unread_by_admin')->default(false)->index();
            $table->timestamp('last_message_at')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('chatbot_messages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('conversation_id')->constrained('chatbot_conversations')->cascadeOnDelete();
            $table->string('sender_type', 20)->index(); // visitor, bot, admin
            $table->foreignId('admin_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('body');
            $table->foreignId('matched_qa_id')->nullable()->constrained('chatbot_qa_items')->nullOnDelete();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_messages');
        Schema::dropIfExists('chatbot_conversations');
        Schema::dropIfExists('chatbot_qa_items');
    }
};
