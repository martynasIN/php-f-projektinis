<?php

namespace App\Http\Controllers;

use App\Events\QueueUpdated;
use App\Models\QueueItem;
use App\Models\Room;
use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QueueController extends Controller
{
	public function index(Room $room)
	{
		return $room->queueItems()->with('track')->orderBy('position')->get();
	}

	public function store(Request $request, Room $room)
	{
		$validated = $request->validate([
			'provider' => ['required','string'],
			'provider_id' => ['required','string'],
			'title' => ['required','string','max:200'],
			'thumbnail_url' => ['nullable','url'],
			'duration' => ['nullable','integer','min:0'],
		]);

		$track = Track::firstOrCreate(
			['provider' => $validated['provider'], 'provider_id' => $validated['provider_id']],
			['title' => $validated['title'], 'thumbnail_url' => $validated['thumbnail_url'] ?? null, 'duration' => $validated['duration'] ?? null]
		);

		$nextPosition = ($room->queueItems()->max('position') ?? 0) + 1;
		$item = QueueItem::create([
			'room_id' => $room->id,
			'track_id' => $track->id,
			'user_id' => null,
			'position' => $nextPosition,
			'played' => false,
		]);

		QueueUpdated::dispatch($room);
		return $item->load('track');
	}

	public function update(Request $request, Room $room, QueueItem $queueItem)
	{
		$validated = $request->validate([
			'position' => ['required','integer','min:1'],
		]);

		DB::transaction(function() use ($room, $queueItem, $validated) {
			$current = $queueItem->position;
			$new = $validated['position'];
			if ($new === $current) return;

			if ($new > $current) {
				QueueItem::where('room_id',$room->id)->whereBetween('position', [$current+1, $new])->decrement('position');
			} else {
				QueueItem::where('room_id',$room->id)->whereBetween('position', [$new, $current-1])->increment('position');
			}
			$queueItem->update(['position' => $new]);
		});

		QueueUpdated::dispatch($room);
		return $queueItem->fresh()->load('track');
	}

	public function destroy(Room $room, QueueItem $queueItem)
	{
		$pos = $queueItem->position;
		$queueItem->delete();
		QueueItem::where('room_id',$room->id)->where('position','>', $pos)->decrement('position');
		QueueUpdated::dispatch($room);
		return response()->noContent();
	}
}
