<?php

namespace App\Http\Controllers;

use App\Services\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function send(Request $request, ChatbotService $chatbot): JsonResponse
    {
        $validated = $request->validate([
            'pesan' => ['required', 'string', 'min:1', 'max:500'],
        ]);

        return response()->json($chatbot->ask($validated['pesan']));
    }
}
