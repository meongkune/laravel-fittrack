<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DietLog;

class DietController extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('aid')) return redirect('/login');

        $aid = session('aid');
        $today = now()->format('Y-m-d');

        // 탭 필터(전체/아침/점심/저녁/간식)
        $meal = $request->get('meal', 'all'); // all|아침|점심|저녁|간식

        $q = DietLog::where('account_id', $aid)->orderBy('date','desc')->orderBy('id','desc');
        if ($meal !== 'all') $q->where('meal_type', $meal);

        $logs = $q->get();

        // 날짜별 그룹
        $grouped = $logs->groupBy(fn($row) => $row->date->format('Y-m-d'));

        // 상단 “오늘 영양 섭취 현황”은 탭필터와 무관하게 "오늘 전체"로 잡는게 보통 더 자연스러움
        $todayLogs = DietLog::where('account_id',$aid)->where('date',$today)->get();

        $todaySum = [
            'kcal' => (int)$todayLogs->sum('intake_kcal'),
            'protein' => (int)$todayLogs->sum('protein_g'),
            'carbs' => (int)$todayLogs->sum('carbs_g'),
            'fat' => (int)$todayLogs->sum('fat_g'),
        ];

        // 목표치는 일단 고정(원하면 accounts에 저장해서 개인화 가능)
        $goals = [
            'kcal' => 2000,
            'protein' => 150,
            'carbs' => 250,
            'fat' => 65,
        ];

        return view('diets.index', [
            'today' => $today,
            'meal' => $meal,
            'grouped' => $grouped,
            'todaySum' => $todaySum,
            'goals' => $goals,
        ]);
    }

    public function store(Request $request)
    {
        if (!session()->has('aid')) {
            return response()->json(['error'=>'unauthorized'], 401);
        }

        $data = $request->validate([
            'date' => 'required|date',
            'meal_type' => 'required|string',
            'food' => 'required|string|max:255',
            'intake_kcal' => 'required|integer|min:0',
            'protein_g' => 'nullable|integer|min:0',
            'carbs_g' => 'nullable|integer|min:0',
            'fat_g' => 'nullable|integer|min:0',
            'memo' => 'nullable|string|max:255',
        ]);

        $data['account_id'] = session('aid');

        $saved = DietLog::create($data);

        return response()->json($saved);
    }

     public function update(Request $request, $id)
    {
        if (!session()->has('aid')) return response()->json(['error'=>'unauthorized'], 401);

        $aid = session('aid');

        $diet = DietLog::where('account_id', $aid)->findOrFail($id);

        $data = $request->validate([
            'date' => 'required|date',
            'meal_type' => 'required|string|max:50',
            'food' => 'required|string|max:255',
            'intake_kcal' => 'nullable|integer',
            'protein_g' => 'nullable|integer',
            'carbs_g' => 'nullable|integer',
            'fat_g' => 'nullable|integer',
            'memo' => 'nullable|string|max:255',
        ]);

        $diet->update($data);
        return response()->json($diet);
    }

    public function destroy($id)
    {
        if (!session()->has('aid')) return response()->json(['error'=>'unauthorized'], 401);

        $aid = session('aid');

        $diet = DietLog::where('account_id', $aid)->findOrFail($id);
        $diet->delete();

        return response()->json(['ok'=>true]);
    }
}
