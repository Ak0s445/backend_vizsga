<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Berles extends Model
{
	protected $table = 'berlesek';

	protected $fillable = [
		'uid',
		'chefId',
		'startDate',
		'endDate',
		'dailyRate',
		'baseFee',
	];

	protected $casts = [
		'uid' => 'integer',
		'chefId' => 'integer',
		'startDate' => 'datetime',
		'endDate' => 'datetime',
		'dailyRate' => 'integer',
		'baseFee' => 'integer',
	];

	protected $appends = ['totalPrice'];

	public function getTotalPriceAttribute()
	{
		if (! $this->startDate || ! $this->endDate) {
			return null;
		}

		$start = $this->startDate instanceof Carbon
			? $this->startDate
			: Carbon::parse($this->startDate);

		$end = $this->endDate instanceof Carbon
			? $this->endDate
			: Carbon::parse($this->endDate);

		$days = $start->diffInDays($end) + 1;

		$daily = $this->dailyRate ?? 0;
		$base = $this->baseFee ?? 0;

		return $base + ($daily * $days);
	}
}