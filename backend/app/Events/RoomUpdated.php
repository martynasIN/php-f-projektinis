<?php

namespace App\Events;

use App\Models\Room;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RoomUpdated implements ShouldBroadcast
{
	use Dispatchable, InteractsWithSockets, SerializesModels;

	public function __construct(public Room $room) {}

	public function broadcastOn(): Channel
	{
		return new Channel('room.'.$this->room->id);
	}

	public function broadcastAs(): string
	{
		return 'RoomUpdated';
	}

	public function broadcastWith(): array
	{
		return [
			'room' => $this->room->toArray(),
		];
	}
}
