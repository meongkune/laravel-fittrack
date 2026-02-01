<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WorkoutLog;
use App\Models\Exercise;
use Carbon\Carbon;




class WorkoutController extends Controller
{
    public function destroy($id)
{
    if (!session()->has('aid')) return response()->json(['error'=>'unauthorized'], 401);

    $aid = session('aid');

    $w = WorkoutLog::where('account_id', $aid)->findOrFail($id);
    $w->delete();

    return response()->json(['ok'=>true]);
}

public function update(Request $request, $id)
{
    if (!session()->has('aid')) return response()->json(['error'=>'unauthorized'], 401);

    $aid = session('aid');

    $w = WorkoutLog::where('account_id', $aid)->findOrFail($id);

    // 필요한 필드만 업데이트
    $data = $request->validate([
        'date' => 'required|date',
        'exercise_id' => 'required|integer',
        'exercise_name' => 'required|string|max:255',
        'duration_min' => 'nullable|integer',
        'burned_kcal'  => 'nullable|integer',
        'sets'         => 'nullable|integer',
        'reps'         => 'nullable|integer',
        'weight_kg'    => 'nullable|numeric',
        'distance_km'  => 'nullable|numeric',
        'memo'         => 'nullable|string|max:255',
    ]);

    $w->update($data);

    return response()->json($w);
}
    public function store(Request $request)
    {
        // 로그인 체크 (간단)
        if (!session()->has('aid')) {
            return response()->json(['error' => 'unauthorized'], 401);
        }

        $workout = WorkoutLog::create([
            'account_id'   => session('aid'),
            'exercise_id'  => $request->exercise_id,
            'exercise_name' => $request->exercise_name,
            'date'         => $request->date,
            'duration_min' => $request->duration_min,
            'sets'         => $request->sets,
            'reps'         => $request->reps,
            'weight_kg'    => $request->weight_kg,
            'distance_km'  => $request->distance_km,
            'burned_kcal'  => $request->burned_kcal,
            'memo'         => $request->memo,
        ]);

        return response()->json($workout);
    }

  public function index()
{
    if (!session()->has('aid')) {
        return redirect('/login');
    }

    $logs = WorkoutLog::with('exercise')   // ✅ 이거 핵심
        ->where('account_id', session('aid'))
        ->orderBy('date', 'desc')
        ->orderBy('id', 'desc')
        ->get();

    $grouped = $logs->groupBy(fn($row) => Carbon::parse($row->date)->format('Y-m-d'));

     $exercises = Exercise::orderBy('name')->get(); // ✅ 추가

    return view('workouts.index', [
        'grouped' => $grouped,
        'today'   => now()->format('Y-m-d'),
        'exercises' => $exercises // ✅ 추가
    ]);
}
}
