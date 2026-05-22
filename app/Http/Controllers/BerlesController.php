<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berles;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;

class BerlesController extends Controller
{
	public function getBerlesek(): JsonResponse
	{
		$berlesek = Berles::all();
		return response()->json($berlesek);
	}

	public function getBerlesekById($id): JsonResponse
	{
		$berles = Berles::find($id);

		if (! $berles) {
			return response()->json(['message' => 'Bérlés nem található.'], 404);
		}

		return response()->json($berles);
	}

	public function addBerles(Request $request): JsonResponse
	{
		$validator = Validator::make($request->all(), [
			'uid' => 'required|integer',
			'chefId' => 'required|integer',
			'startDate' => 'required|date',
			'endDate' => 'required|date',
			'dailyRate' => 'required|integer',
			'baseFee' => 'required|integer',
		]);

		if ($validator->fails()) {
			return response()->json(['message' => $validator->errors()->first()], 400);
		}

		$start = Carbon::parse($request->input('startDate'));
		$end = Carbon::parse($request->input('endDate'));

		if ($end->lt($start)) {
			return response()->json(['message' => 'A zárónap nem lehet korábbi, mint a kezdőnap.'], 400);
		}

		$tomorrow = Carbon::tomorrow();

		if ($start->lt($tomorrow)) {
			return response()->json(['message' => 'A bérlés kezdőnapja nem lehet korábbi, mint a holnapi nap.'], 400);
		}

		$days = $start->diffInDays($end) + 1;

		if ($days < 3) {
			return response()->json(['message' => 'A bérlés időtartama legalább 3 nap legyen.'], 400);
		}

		if ($days > 14) {
			return response()->json(['message' => 'A bérlés időtartama legfeljebb 14 nap lehet.'], 400);
		}

		$chefId = (int) $request->input('chefId');

		$overlap = Berles::where('chefId', $chefId)
			->where(function ($q) use ($start, $end) {
				$q->where('startDate', '<=', $end->toDateTimeString())
				  ->where('endDate', '>=', $start->toDateTimeString());
			})
			->exists();

		if ($overlap) {
			return response()->json(['message' => 'A séf ezen időszakban már foglalt.'], 400);
		}

		$data = $request->only([
			'uid',
			'chefId',
			'startDate',
			'endDate',
			'dailyRate',
			'baseFee'
		]);

		$created = Berles::create($data);

		return response()->json($created, 201);
	}

	public function deleteBerles($id): JsonResponse
	{
		$berles = Berles::find($id);

		if (! $berles) {
			return response()->json(['message' => 'Bérlés nem található.'], 404);
		}

		$berles->delete();

		return response()->json(['message' => 'Törölve.']);
	}
}