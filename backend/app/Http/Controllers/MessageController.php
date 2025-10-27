<?php

namespace App\Http\Controllers;

use App\Events\MessageCreated;
use App\Models\Message;
use App\Models\Room;
use Illuminate\Http\Request;

class MessageController extends Controller
{
	public function index(Room $room)
	{
		return $room->messages()->latest()->limit(100)->get()->reverse()->values();
	}

	public function store(Request $request, Room $room)
	{
		$validated = $request->validate([
			'content' => ['required','string','max:500'],
		]);
		$message = Message::create([
			'room_id' => $room->id,
			'user_id' => null,
			'content' => $validated['content'],
		]);
		MessageCreated::dispatch($message);
		return response()->json($message, 201);
	}
}
