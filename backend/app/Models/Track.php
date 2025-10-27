<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Track extends Model
{
	/** @use HasFactory<\Database\Factories\TrackFactory> */
	use HasFactory;

	protected $fillable = [
		'provider',
		'provider_id',
		'title',
		'thumbnail_url',
		'duration',
	];

	public function queueItems(): HasMany
	{
		return $this->hasMany(QueueItem::class);
	}
}
