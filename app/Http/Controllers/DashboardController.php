<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WorkoutLog;
use App\Models\DietLog;
use Carbon\Carbon;
use App\Models\Account;


class DashboardController extends Controller
{
    public function index()
    {
        // 로그인 체크
        if (!session()->has('aid')) {
            return redirect('/login');
        }

        $aid = session('aid');
        $account = Account::find($aid);

        // -------------------------
        // (A) KPI (오늘/주간)
        // -------------------------
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek(); // 월요일 기준

        $todayBurned = WorkoutLog::where('account_id', $aid)
            ->where('date', $today->toDateString())
            ->sum('burned_kcal');

        $todayDuration = WorkoutLog::where('account_id', $aid)
            ->where('date', $today->toDateString())
            ->sum('duration_min');

        $weekWorkoutCount = WorkoutLog::where('account_id', $aid)
            ->where('date', '>=', $startOfWeek->toDateString())
            ->count();

        $todayIntake = DietLog::where('account_id', $aid)
            ->where('date', $today->toDateString())
            ->sum('intake_kcal');

        // (오늘 밸런스)
        $todayNet = (int)$todayIntake - (int)$todayBurned;

        // (주간 밸런스)
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd   = Carbon::now()->endOfWeek();

        $weekBurnedSum  = WorkoutLog::where('account_id', $aid)
            ->whereBetween('date', [$weekStart, $weekEnd])
            ->sum('burned_kcal');

        $weekIntakeSum  = DietLog::where('account_id', $aid)
            ->whereBetween('date', [$weekStart, $weekEnd])
            ->sum('intake_kcal');

        $weekNet = (int)$weekBurnedSum  - (int)$weekIntakeSum ;

        // -------------------------
        // (B) 1년 잔디(히트맵)
        // -------------------------
        $end = Carbon::today();
        $start = $end->copy()->subDays(364);

        $gridStart = $start->copy()->startOfWeek(Carbon::SUNDAY);
        $gridEnd   = $end->copy()->endOfWeek(Carbon::SATURDAY);

        $dailyMinutes = WorkoutLog::where('account_id', $aid)
            ->whereBetween('date', [$gridStart->toDateString(), $gridEnd->toDateString()])
            ->selectRaw('date, COALESCE(SUM(duration_min),0) as minutes')
            ->groupBy('date')
            ->pluck('minutes', 'date'); // ['2025-12-17' => 260, ...]

        $colors = [
            0 => '#ebedf0',
            1 => '#9be9a8',
            2 => '#40c463',
            3 => '#30a14e',
            4 => '#216e39',
        ];

        $levelByMinutes = function ($min) {
            if ($min >= 60) return 4;
            if ($min >= 40) return 3;
            if ($min >= 20) return 2;
            if ($min > 0)   return 1;
            return 0;
        };

        $weeks = [];
        $cursor = $gridStart->copy();

        while ($cursor->lte($gridEnd)) {
            $weekKey = $cursor->copy()->startOfWeek(Carbon::SUNDAY)->format('Y-m-d');
            if (!isset($weeks[$weekKey])) $weeks[$weekKey] = [];

            $d = $cursor->format('Y-m-d');
            $min = (int) ($dailyMinutes[$d] ?? 0);
            $lv = $levelByMinutes($min);
            $dow = (int) $cursor->dayOfWeek; // 일=0 ... 토=6

            $weeks[$weekKey][$dow] = [
                'date' => $d,
                'minutes' => $min,
                'level' => $lv,
                'color' => $colors[$lv],
                'inRange' => $cursor->betweenIncluded($start, $end),
            ];

            $cursor->addDay();
        }

        $monthLabels = [];
        $prevMonth = null;
        foreach (array_keys($weeks) as $weekStartKey) {
            $m = Carbon::parse($weekStartKey)->month;
            $monthLabels[] = ($m !== $prevMonth) ? Carbon::parse($weekStartKey)->format('M') : '';
            $prevMonth = $m;
        }
// -------------------------
// (C) 최근 7일 트렌드(차트)
// -------------------------
$end7 = Carbon::today();
$start7 = $end7->copy()->subDays(6);

$labels7 = [];
for ($i=0; $i<7; $i++) {
    $labels7[] = $start7->copy()->addDays($i)->format('n/j');
}

// ✅ 운동: 날짜별 합계(분/소모kcal) - DB에서 바로 집계
$w7 = WorkoutLog::where('account_id', $aid)
    ->whereBetween('date', [$start7->toDateString(), $end7->toDateString()])
    ->selectRaw("DATE(`date`) as d, COALESCE(SUM(duration_min),0) as minutes, COALESCE(SUM(burned_kcal),0) as burned")
    ->groupBy('d')
    ->get()
    ->keyBy('d'); // ['2025-12-17' => row, ...]

// ✅ 식단: 날짜별 섭취kcal 합계 - DB에서 바로 집계
$d7 = DietLog::where('account_id', $aid)
    ->whereBetween('date', [$start7->toDateString(), $end7->toDateString()])
    ->selectRaw("DATE(`date`) as d, COALESCE(SUM(intake_kcal),0) as intake")
    ->groupBy('d')
    ->get()
    ->keyBy('d');

$weekMinutesArr = [];
$weekBurnedArr  = [];
$weekIntakeArr  = [];

for ($i=0; $i<7; $i++) {
    $d = $start7->copy()->addDays($i)->toDateString();

    $weekMinutesArr[] = (int)($w7[$d]->minutes ?? 0);
    $weekBurnedArr[]  = (int)($w7[$d]->burned  ?? 0);
    $weekIntakeArr[]  = (int)($d7[$d]->intake  ?? 0);
}


        // -------------------------
        // (D) TOP 운동 + 최근 기록
        // -------------------------
        $start30 = Carbon::today()->subDays(29);

        $topExercises = WorkoutLog::where('account_id', $aid)
            ->whereBetween('date', [$start30->toDateString(), Carbon::today()->toDateString()])
            ->selectRaw('exercise_name, COUNT(*) as cnt')
            ->groupBy('exercise_name')
            ->orderByDesc('cnt')
            ->limit(3)
            ->get();

        $recentWorkouts = WorkoutLog::where('account_id', $aid)
            ->orderBy('date','desc')->orderBy('id','desc')
            ->limit(5)->get();

        $recentDiets = DietLog::where('account_id', $aid)
            ->orderBy('date','desc')->orderBy('id','desc')
            ->limit(5)->get();


// -------------------------
// (E) 오늘 타임라인(운동+식단) : datetime 없이 "시간대"로 연출
// -------------------------
$todayStr = Carbon::today()->toDateString();

// 오늘 운동/식단 가져오기
$todayWorkouts = WorkoutLog::where('account_id', $aid)
    ->where('date', $todayStr)
    ->orderBy('id', 'asc')
    ->get();

$todayDiets = DietLog::where('account_id', $aid)
    ->where('date', $todayStr)
    ->orderBy('id', 'asc')
    ->get();

// 시간대 슬롯 정의(대시보드 연출용)
$slots = [
    '아침' => ['label' => '아침', 'icon' => '🌅', 'hint' => '가볍게 시작'],
    '점심' => ['label' => '점심', 'icon' => '☀️', 'hint' => '에너지 보충'],
    '저녁' => ['label' => '저녁', 'icon' => '🌆', 'hint' => '메인 루틴'],
    '밤'  => ['label' => '밤',  'icon' => '🌙', 'hint' => '회복/마무리'],
];

// 식단은 meal_type을 시간대로 매핑
$mealToSlot = [
    '아침' => '아침',
    '점심' => '점심',
    '저녁' => '저녁',
    '간식' => '밤',   // 간식은 보통 밤쪽 연출이 자연스러움
];

// 운동은 datetime 없으니 "개수/순서"로 시간대 배정(연출)
$workoutSlotOrder = ['아침','저녁','밤','점심']; // 보기 좋게 섞어도 됨
$workoutEvents = $todayWorkouts->map(function($w, $i) use ($workoutSlotOrder) {
    $slot = $workoutSlotOrder[min($i, count($workoutSlotOrder)-1)];
    return [
        'slot' => $slot,
        'type' => 'workout',
        'title' => $w->exercise_name ?? '운동',
        'sub' => trim(
            (($w->duration_min ?? 0) ? ($w->duration_min.'분') : '') .
            (($w->burned_kcal ?? 0) ? (' · '.$w->burned_kcal.'kcal') : '')
        ),
        'emoji' => '🏋️',
    ];
})->toArray();

// 식단 이벤트
$dietEvents = $todayDiets->map(function($d) use ($mealToSlot) {
    $slot = $mealToSlot[$d->meal_type] ?? '점심';
    return [
        'slot' => $slot,
        'type' => 'diet',
        'title' => $d->food ?? '식사',
        'sub' => trim(($d->meal_type ?? '').' · '.(($d->intake_kcal ?? 0).'kcal')),
        'emoji' => '🍽️',
    ];
})->toArray();

// 슬롯별로 합쳐서 타임라인 구성 (아침→점심→저녁→밤)
$timeline = [];
foreach (['아침','점심','저녁','밤'] as $slotKey) {
    $items = array_values(array_filter(array_merge($workoutEvents, $dietEvents), fn($e) => $e['slot'] === $slotKey));
    $timeline[] = [
        'slot' => $slotKey,
        'icon' => $slots[$slotKey]['icon'],
        'hint' => $slots[$slotKey]['hint'],
        'items' => $items,
        'count' => count($items),
    ];
}

// "상태 배지" (차트/통계 말고 상태 언어)
$badges = [];
$badges[] = [
    'text' => ($todayDuration >= 90 ? 'HIGH INTENSITY' : ($todayDuration >= 30 ? 'LIGHT TRAINING' : 'REST MODE')),
    'tone' => ($todayDuration >= 90 ? 'danger' : ($todayDuration >= 30 ? 'info' : 'secondary')),
];
$badges[] = [
    'text' => ($todayNet <= -300 ? 'CALORIE DEFICIT' : ($todayNet >= 300 ? 'CALORIE SURPLUS' : 'BALANCED')),
    'tone' => ($todayNet <= -300 ? 'success' : ($todayNet >= 300 ? 'warning' : 'secondary')),
];
$badges[] = [
    'text' => ($weekWorkoutCount >= 5 ? 'CONSISTENT WEEK' : 'BUILDING HABIT'),
    'tone' => ($weekWorkoutCount >= 5 ? 'primary' : 'secondary'),
];

// -------------------------
// (A-2) KPI 비교(전날/전주 대비 %)
// -------------------------
$yesterday = Carbon::yesterday();
$prevWeekStart = $startOfWeek->copy()->subWeek();
$prevWeekEnd   = $prevWeekStart->copy()->endOfWeek();

// (1) 오늘 소모 칼로리 vs 어제 소모 칼로리
$yesterdayBurned = WorkoutLog::where('account_id', $aid)
    ->where('date', $yesterday->toDateString())
    ->sum('burned_kcal');

// (2) 오늘 운동 시간 vs 어제 운동 시간
$yesterdayDuration = WorkoutLog::where('account_id', $aid)
    ->where('date', $yesterday->toDateString())
    ->sum('duration_min');

// (3) 주간 운동 횟수 vs 지난주 운동 횟수
$prevWeekWorkoutCount = WorkoutLog::where('account_id', $aid)
    ->whereBetween('date', [$prevWeekStart->toDateString(), $prevWeekEnd->toDateString()])
    ->count();

// (4) 오늘 섭취 칼로리 vs 어제 섭취 칼로리
$yesterdayIntake = DietLog::where('account_id', $aid)
    ->where('date', $yesterday->toDateString())
    ->sum('intake_kcal');

// 퍼센트 계산 함수 (기준값이 0이면 0으로 처리)
$calcPct = function($current, $base){
    $current = (float)$current;
    $base    = (float)$base;
    if ($base <= 0) return 0; // 어제/지난주가 0이면 비교 의미 없으니 0%
    return (int) round((($current - $base) / $base) * 100);
};

$burnedPct   = $calcPct($todayBurned, $yesterdayBurned);
$durationPct = $calcPct($todayDuration, $yesterdayDuration);
$weekCntPct  = $calcPct($weekWorkoutCount, $prevWeekWorkoutCount);
$intakePct   = $calcPct($todayIntake, $yesterdayIntake);




        return view('dashboard.index', [
            'userName' => $account?->name ?? '사용자',

            'todayBurned' => $todayBurned,
            'todayDuration' => $todayDuration,
            'weekWorkoutCount' => $weekWorkoutCount,
            'todayIntake' => $todayIntake,

            'weeks' => $weeks,
            'monthLabels' => $monthLabels,

            'labels7' => $labels7,
            'weekMinutes' => $weekMinutesArr,
          'weekBurned' => $weekBurnedArr,
            'weekIntake' => $weekIntakeArr,


            'weekNet' => $weekNet,
            'todayNet' => $todayNet,
            'topExercises' => $topExercises,
            'recentWorkouts' => $recentWorkouts,
            'recentDiets' => $recentDiets,
            'timeline' => $timeline,
'badges' => $badges,

'burnedPct'   => $burnedPct,
'durationPct' => $durationPct,
'weekCntPct'  => $weekCntPct,
'intakePct'   => $intakePct,


        ]);

        
    }
}
