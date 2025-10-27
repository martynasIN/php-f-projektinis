<?php

namespace App\Http\Controllers;

use App\Events\RoomUpdated;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoomController extends Controller
{
	public function index()
	{
		return Room::query()->orderBy('created_at','desc')->paginate(20);
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'name' => ['required','string','max:100'],
		]);

		$room = Room::create([
			'name' => $validated['name'],
			'slug' => Str::slug($validated['name']).'-'.Str::random(5),
		]);

		RoomUpdated::dispatch($room);
		return response()->json($room, 201);
	}

	public function show(Room $room)
	{
		return $room->load(['currentTrack','queueItems' => function($q){$q->orderBy('position');}, 'messages' => function($q){$q->latest()->limit(50);}]);
	}

	public function update(Request $request, Room $room)
	{
		$validated = $request->validate([
			'name' => ['sometimes','string','max:100'],
			'current_track_id' => ['nullable','integer','exists:tracks,id'],
			'is_playing' => ['sometimes','boolean'],
			'playback_position' => ['sometimes','integer','min:0'],
		]);

		$room->fill($validated)->save();
		RoomUpdated::dispatch($room->fresh());
		return $room;
	}

	public function destroy(Room $room)
	{
		$room->delete();
		return response()->noContent();
	}
}
