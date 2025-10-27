<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QueueItem extends Model
{
	/** @use HasFactory<\Database\Factories\QueueItemFactory> */
	use HasFactory;

	protected $fillable = [
		'room_id',
		'track_id',
		'user_id',
		'position',
		'played',
	];

	public function room(): BelongsTo
	{
		return $this->belongsTo(Room::class);
	}

	public function track(): BelongsTo
	{
		return $this->belongsTo(Track::class);
	}
}
