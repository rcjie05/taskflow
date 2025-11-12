<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller {
    public function index() {
        return Message::with(['sender'])->orderBy('created_at', 'asc')->get();
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'text' => 'required|string',
        ]);

        $message = Message::create([
            'from' => $request->user()->id,
            'text' => $validated['text'],
        ]);

        return response()->json($message, 201);
    }

    public function show($id) {
        return Message::with(['sender'])->findOrFail($id);
    }

    public function update(Request $request, $id) {
        return response()->json(['message' => 'Update not supported'], 405);
    }

    public function destroy($id) {
        $message = Message::findOrFail($id);
        if ($message->from !== request()->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $message->delete();
        return response()->json(null, 204);
    }
}