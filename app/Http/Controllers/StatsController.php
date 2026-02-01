<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\WorkoutLog;
use App\Models\DietLog;
use App\Models\Account;

class StatsController extends Controller
{
    public function index()
    {
        if (!session()->has('aid')) return redirect('/login');

        // 첫 진입은 월간으로
        return view('stats.index');
    }

    public function data(Request $request)
    {
        if (!session()->has('aid')) return response()->json(['error'=>'unauthorized'], 401);

        $aid = session('aid');
        $mode = $request->get('mode', 'month'); // week|month|year

        $user = Account::findOrFail($aid);

        // 기간 계산
        $now = Carbon::now();
        if ($mode === 'week') {
            $start = $now->copy()->startOfWeek();
            $end   = $now->copy()->endOfWeek();
        } elseif ($mode === 'year') {
            $start = $now->copy()->startOfYear();
            $end   = $now->copy()->endOfYear();
        } else {
            $start = $now->copy()->startOfMonth();
            $end   = $now->copy()->endOfMonth();
        }

        // ---------------------------
        // 1) 상단 KPI 카드들
        // ---------------------------
$workoutQ = WorkoutLog::where('account_id', $aid)
    ->whereBetween('date', [$start->toDateString(), $end->toDateString()]);

$dietQ = DietLog::where('account_id', $aid)
    ->whereBetween('date', [$start->toDateString(), $end->toDateString()]);

$workoutCount = (int) $workoutQ->count();

// 총 운동 시간(분)
$totalMinutes = (int) $workoutQ->sum('duration_min');

// 총 소모 칼로리
$totalBurned = (int) $workoutQ->sum('burned_kcal');

// 평균 일일 섭취 칼로리 = (기간 섭취합 / 기간 일수)
$totalIntake = (int) $dietQ->sum('intake_kcal');
$days = max(1, $start->diffInDays($end) + 1);
$avgDailyIntake = (int) round($totalIntake / $days);

        // ---------------------------
        // 2) 그래프 데이터
        // ---------------------------

        // (A) 운동 종류 분포 (exercise_id 기준 count)
        $typeDist = WorkoutLog::where('workout_logs.account_id', $aid)
    ->whereBetween('workout_logs.date', [$start->toDateString(), $end->toDateString()])
    ->leftJoin('exercises', 'workout_logs.exercise_id', '=', 'exercises.id')
    ->selectRaw('COALESCE(exercises.name, CONCAT("#", workout_logs.exercise_id)) as label, COUNT(*) as cnt')
    ->groupBy('label')
    ->orderByDesc('cnt')
    ->get()
    ->map(fn($row)=>[
        'label' => $row->label,
        'count' => (int)$row->cnt,
    ]);


        // (B) 월별 운동 추이 (mode=month이면 "일자별", mode=year이면 "월별", mode=week이면 "요일별")
        if ($mode === 'year') {
            $trend = WorkoutLog::where('account_id',$aid)
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->selectRaw('MONTH(date) as x, COUNT(*) as y')
                ->groupBy('x')->orderBy('x')->get();
            $labels = $trend->pluck('x')->map(fn($m)=>$m.'월')->toArray();
             $timeTrend = WorkoutLog::where('account_id',$aid)
        ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
        ->selectRaw('MONTH(date) as x, AVG(duration_min) as avg_min')
        ->groupBy('x')->orderBy('x')->get();
    $timeLabels = $timeTrend->pluck('x')->map(fn($m)=>$m.'월')->toArray();
        } else {
            $trend = WorkoutLog::where('account_id',$aid)
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->selectRaw('DATE(date) as x, COUNT(*) as y')
                ->groupBy('x')->orderBy('x')->get();
            $labels = $trend->pluck('x')->map(fn($d)=>Carbon::parse($d)->format('n/j'))->toArray();
            $timeTrend = WorkoutLog::where('account_id',$aid)
        ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
        ->selectRaw('DATE(date) as x, AVG(duration_min) as avg_min')
        ->groupBy('x')->orderBy('x')->get();
    $timeLabels = $timeTrend->pluck('x')->map(fn($d)=>Carbon::parse($d)->format('n/j'))->toArray();
        }
        $trendData = $trend->pluck('y')->map(fn($v)=>(int)$v)->toArray();
        $avgMinutesData = $timeTrend->pluck('avg_min')->map(fn($v)=> (int) round($v ?? 0))->toArray();

        // (C) 주간 목표 대비 실적 (bar)
        // 이번 주 4주치(최근 4주)로 만들면 화면이 예뻐짐
        $barsLabels = [];
        $goalBars = [];
        $actualBars = [];
        for ($i=3; $i>=0; $i--) {
            $ws = Carbon::now()->startOfWeek()->subWeeks($i);
            $we = $ws->copy()->endOfWeek();
            $barsLabels[] = (4-$i).'주차';
            $goalBars[] = (int)$user->goal_weekly_workouts;
            $actualBars[] = (int) WorkoutLog::where('account_id',$aid)
                ->whereBetween('date', [$ws->toDateString(), $we->toDateString()])
                ->count();
        }
// (D) ✅ 주간 운동시간 목표 vs 실적 / 주간 소모칼로리 목표 vs 실적 (최근 4주)
$barsLabels2 = [];
$goalMinBars = [];
$actualMinBars = [];
$goalBurnBars = [];
$actualBurnBars = [];

for ($i=3; $i>=0; $i--) {
    $ws = Carbon::now()->startOfWeek()->subWeeks($i);
    $we = $ws->copy()->endOfWeek();

    $barsLabels2[] = (4-$i).'주차';

    // 목표(계정에 저장된 주간 목표)
    $goalMinBars[]  = (int)($user->goal_weekly_minutes ?? 150);
    $goalBurnBars[] = (int)($user->goal_weekly_burned_kcal ?? 2000);

    // 실적(그 주의 합계)
    $actualMinBars[] = (int) WorkoutLog::where('account_id', $aid)
        ->whereBetween('date', [$ws->toDateString(), $we->toDateString()])
        ->sum('duration_min');

    $actualBurnBars[] = (int) WorkoutLog::where('account_id', $aid)
        ->whereBetween('date', [$ws->toDateString(), $we->toDateString()])
        ->sum('burned_kcal');
}

        return response()->json([
            
            'kpi' => [
                  'workoutCount'   => $workoutCount,
    'totalMinutes'   => $totalMinutes,
    'totalBurned'    => $totalBurned,
    'avgDailyIntake' => $avgDailyIntake,
            ],
            'charts' => [
                'trend' => ['labels'=>$labels, 'data'=>$trendData],
                 'avgMinutesTrend' => ['labels'=>$timeLabels, 'data'=>$avgMinutesData], 
                'weeklyGoal' => [
                    'labels'=>$barsLabels,
                    'goal'=>$goalBars,
                    'actual'=>$actualBars
                ],
                'typeDist'=>$typeDist,
                'weeklyMinutes' => [
    'labels' => $barsLabels2,
    'goal'   => $goalMinBars,
    'actual' => $actualMinBars,
],
'weeklyBurned' => [
    'labels' => $barsLabels2,
    'goal'   => $goalBurnBars,
    'actual' => $actualBurnBars,
],

            ],
        ]);
    }
}
