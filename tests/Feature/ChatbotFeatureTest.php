<?php

namespace Tests\Feature;

use App\Domain\Chatbot\Models\ChatbotConversation;
use App\Domain\Chatbot\Models\ChatbotQaItem;
use App\Domain\Settings\Models\AdminNotification;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatbotFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_chatbot_replies_from_admin_knowledge_base_and_logs_conversation(): void
    {
        $token = 'asbu_test_session_01';

        $response = $this->postJson('/ar/chatbot/message', [
            'token' => $token,
            'message' => 'ما هي منظومة MENOS و ASBU Cloud؟',
        ]);

        $response->assertOk()
            ->assertJsonPath('config.enabled', true)
            ->assertJsonPath('conversation.status', 'bot_active');

        $messages = $response->json('conversation.messages');
        $this->assertCount(2, $messages);
        $this->assertSame('visitor', $messages[0]['sender']);
        $this->assertSame('bot', $messages[1]['sender']);
        $this->assertStringContainsString('MENOS', $messages[1]['body']);

        $this->assertDatabaseHas('chatbot_conversations', [
            'session_token' => $token,
            'locale' => 'ar',
        ]);
    }

    public function test_visitor_can_escalate_to_admin_and_admin_can_reply_and_toggle_bot(): void
    {
        $token = 'asbu_test_session_02';

        $escalate = $this->postJson('/ar/chatbot/escalate', [
            'token' => $token,
            'visitor_name' => 'أحمد المذيع',
            'visitor_email' => 'ahmed@tda.dz',
            'visitor_organization' => 'TDA Algeria',
            'message' => 'نحتاج تنسيق تردد بث مباشر لندوة الأسبوع القادم.',
        ]);

        $escalate->assertOk()
            ->assertJsonPath('conversation.status', ChatbotConversation::STATUS_NEEDS_ADMIN);

        $conversation = ChatbotConversation::query()->where('session_token', $token)->firstOrFail();
        $this->assertTrue($conversation->unread_by_admin);
        $this->assertSame(1, AdminNotification::query()->where('subject', 'like', '%Chatbot%')->count());

        $admin = User::query()->where('email', 'admin@asbucenter.local')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/chatbot')
            ->assertOk();

        // Admin replies directly into the visitor chat conversation
        $this->actingAs($admin)
            ->post("/admin/chatbot/conversations/{$conversation->id}/reply", [
                'body' => 'مرحباً أحمد، سيتواصل معك فريق العمليات فوراً وتمت برمجة الحجز.',
                'status' => ChatbotConversation::STATUS_ADMIN_REPLIED,
            ])
            ->assertRedirect();

        $conversation->refresh();
        $this->assertFalse($conversation->unread_by_admin);
        $this->assertSame(ChatbotConversation::STATUS_ADMIN_REPLIED, $conversation->status);

        // Visitor polls history and sees the admin reply
        $history = $this->getJson("/ar/chatbot/history?token={$token}");
        $history->assertOk()
            ->assertJsonPath('conversation.status', ChatbotConversation::STATUS_ADMIN_REPLIED);

        $last = collect($history->json('conversation.messages'))->last();
        $this->assertSame('admin', $last['sender']);
        $this->assertStringContainsString('فريق العمليات', $last['body']);

        // Admin can add Q&A item and disable Chatbot globally
        $this->actingAs($admin)
            ->post('/admin/chatbot/qa', [
                'category' => 'general',
                'keywords_ar' => 'تردد,بث',
                'keywords_en' => 'frequency',
                'question_ar' => 'سؤال اختبار التردد',
                'question_en' => 'Test frequency question',
                'question_fr' => 'Question fréquence',
                'answer_ar' => 'إجابة اختبار التردد',
                'answer_en' => 'Test frequency answer',
                'answer_fr' => 'Réponse fréquence',
                'is_active' => true,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('chatbot_qa_items', ['question_en' => 'Test frequency question']);

        $this->actingAs($admin)
            ->put('/admin/chatbot/settings', [
                'enabled' => false,
                'allow_visitor_escalation' => true,
                'show_quick_prompts' => true,
                'accent_tone' => 'teal_cyan',
                'bot_name_ar' => 'مساعد ASBU',
                'bot_name_en' => 'ASBU Bot',
                'bot_name_fr' => 'Bot ASBU',
                'welcome_ar' => 'أهلا بكم',
                'welcome_en' => 'Welcome',
                'welcome_fr' => 'Bienvenue',
                'offline_ar' => 'غير متاح',
                'offline_en' => 'Unavailable',
                'offline_fr' => 'Indisponible',
            ])
            ->assertRedirect();

        $this->postJson('/ar/chatbot/message', [
            'token' => $token,
            'message' => 'مرحبا',
        ])->assertStatus(403);
    }
}
