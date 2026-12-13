<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogChat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogChatController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim($request->string('q')->toString());
        $dialihkan = $request->boolean('dialihkan');

        $query = LogChat::query()->latest('waktu')->latest('id');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('pertanyaan', 'like', "%{$q}%")
                    ->orWhere('jawaban', 'like', "%{$q}%");
            });
        }

        if ($dialihkan) {
            $query->where('dialihkan_ke_admin', true);
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('admin.log-chat.index', compact('logs', 'q', 'dialihkan'));
    }
}
