<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\AdvisorChatRequest;
use App\Services\Frontend\AdvisorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Chatbot tư vấn khoá học ở trang chủ (khách cũng dùng được). Lịch sử ngắn lưu trong session.
 */
class AdvisorController extends Controller
{
    public function __construct(private readonly AdvisorService $advisor) {}

    public function chat(AdvisorChatRequest $request): JsonResponse
    {
        $reply = $this->advisor->ask($request->user(), (string) $request->ip(), $request->session(), $request->chatMessage());

        return response()->json(['reply' => $reply]);
    }

    public function reset(Request $request): JsonResponse
    {
        $this->advisor->reset($request->session());

        return response()->json(['ok' => true]);
    }
}
