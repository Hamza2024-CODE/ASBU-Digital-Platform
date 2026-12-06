<?php

namespace App\Http\Controllers\Public;

use App\Domain\Chatbot\Services\ChatbotEngineService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function __construct(
        private readonly ChatbotEngineService $engine,
    ) {}

    public function history(Request $request, string $locale): JsonResponse
    {
        $config = $this->engine->publicConfig($locale);
        $token = trim((string) $request->query('token', ''));

        if ($token === '' || ! preg_match('/^[a-zA-Z0-9_-]{12,72}$/', $token)) {
            return response()->json([
                'config' => $config,
                'conversation' => ['status' => 'new', 'messages' => []],
            ]);
        }

        return response()->json([
            'config' => $config,
            'conversation' => $this->engine->history($token, $locale),
        ]);
    }

    public function sendMessage(Request $request, string $locale): JsonResponse
    {
        $config = $this->engine->publicConfig($locale);
        if (! $config['enabled']) {
            return response()->json([
                'message' => 'Chatbot assistant is currently disabled by administrator.',
            ], 403);
        }

        $data = $request->validate([
            'token' => ['required', 'string', 'min:12', 'max:72', 'regex:/^[a-zA-Z0-9_-]+$/'],
            'message' => ['required', 'string', 'min:1', 'max:1200'],
            'qa_id' => ['nullable', 'integer', 'min:1'],
        ]);

        $conversation = $this->engine->respond(
            $locale,
            $data['token'],
            $data['message'],
            isset($data['qa_id']) ? (int) $data['qa_id'] : null,
            $request->ip(),
        );

        return response()->json([
            'config' => $config,
            'conversation' => $conversation,
        ]);
    }

    public function escalate(Request $request, string $locale): JsonResponse
    {
        $config = $this->engine->publicConfig($locale);
        if (! $config['enabled'] || ! $config['allowEscalation']) {
            return response()->json([
                'message' => 'Direct escalation is disabled.',
            ], 403);
        }

        $data = $request->validate([
            'token' => ['required', 'string', 'min:12', 'max:72', 'regex:/^[a-zA-Z0-9_-]+$/'],
            'visitor_name' => ['required', 'string', 'min:2', 'max:120'],
            'visitor_email' => ['nullable', 'email', 'max:160'],
            'visitor_organization' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:3', 'max:1500'],
        ]);

        $conversation = $this->engine->escalate($locale, $data['token'], $data, $request->ip());

        return response()->json([
            'config' => $config,
            'conversation' => $conversation,
        ]);
    }
}
