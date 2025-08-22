<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
	/** @use HasFactory<\Database\Factories\RoomFactory> */
	use HasFactory;

	protected $fillable = [
		'name',
		'slug',
		'current_track_id',
		'is_playing',
		'playback_position',
		'last_synced_at',
	];

	public function queueItems(): HasMany
	{
		return $this->hasMany(QueueItem::class);
	}

	public function messages(): HasMany
	{
		return $this->hasMany(Message::class);
	}

	public function currentTrack(): BelongsTo
	{
		return $this->belongsTo(Track::class, 'current_track_id');
	}
}
