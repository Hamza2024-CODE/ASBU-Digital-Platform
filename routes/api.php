<?php

use App\Domain\Notifications\Models\PushSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', fn () => response()->json([
        'service' => 'ASBU Digital Platform API',
        'status' => 'ok',
        'version' => 'v1',
    ]));

    Route::post('/push/subscribe', function (Request $request) {
        $data = $request->validate([
            'endpoint' => ['required', 'url', 'max:1000'],
            'keys.p256dh' => ['nullable', 'string', 'max:255'],
            'keys.auth' => ['nullable', 'string', 'max:255'],
            'locale' => ['nullable', 'in:ar,en,fr'],
        ]);

        $hash = hash('sha256', $data['endpoint']);
        PushSubscription::query()->updateOrCreate(
            ['endpoint_hash' => $hash],
            [
                'endpoint' => $data['endpoint'],
                'public_key' => $data['keys']['p256dh'] ?? null,
                'auth_token' => $data['keys']['auth'] ?? null,
                'locale' => $data['locale'] ?? 'ar',
                'is_active' => true,
            ],
        );

        return response()->json(['subscribed' => true], 201);
    })->middleware('throttle:20,1');
});
