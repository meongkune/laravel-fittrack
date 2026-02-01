@extends('layout')
@section('title','통계')

@section('content')
<h3 class="mb-1">통계 📊</h3>
<p class="text-muted">나의 운동/식단 기록을 자세히 분석하세요</p>

<div class="d-flex gap-2 mb-4">
  <button class="btn btn-outline-secondary btnMode" data-mode="week">주간</button>
  <button class="btn btn-primary btnMode" data-mode="month">월간</button>
  <button class="btn btn-outline-secondary btnMode" data-mode="year">연간</button>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card p-3">
    <div class="text-muted small">총 운동 시간</div>
    <div class="fs-4 fw-bold" id="kpiTotalMinutes">0분</div>
  </div></div>

  <div class="col-md-3"><div class="card p-3">
    <div class="text-muted small">총 소모 칼로리</div>
    <div class="fs-4 fw-bold" id="kpiTotalBurned">0 kcal</div>
  </div></div>

  <div class="col-md-3"><div class="card p-3">
    <div class="text-muted small">운동 횟수</div>
    <div class="fs-4 fw-bold" id="kpiWorkoutCount">0회</div>
  </div></div>

  <div class="col-md-3"><div class="card p-3">
    <div class="text-muted small">평균 일일 섭취 칼로리</div>
    <div class="fs-4 fw-bold" id="kpiAvgIntake">0 kcal</div>
  </div></div>
</div>


<div class="row g-3">
  <div class="col-md-6">
    <div class="card p-3">
      <div class="fw-bold mb-2">월별 운동 추이</div>
      <canvas id="chartTrend" ></canvas>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card p-3">
      <div class="fw-bold mb-2">주간 목표 대비 실적</div>
      <canvas id="chartWeekly"></canvas>
    </div>
  </div>
</div>

<div class="row g-3 mt-1">
  <div class="col-md-6">
    <div class="card p-3">
      <div class="fw-bold mb-2">운동 종류별 분포</div>
      <div style="height:350px;">
  <canvas id="chartTypeDonut"></canvas>
</div>


    </div>
  </div>

  <div class="col-md-6">
    <div class="card p-3">
      <div class="fw-bold mb-2">평균 운동 시간 추이</div>
      <canvas id="chartAvgMinutes" ></canvas>
    </div>
  </div>
</div>


<!-- <div class="row g-3 mt-1">
  <div class="col-md-6">
    <div class="card p-3">
      <div class="fw-bold mb-2">주간 운동 시간 목표 대비 실적</div>
      <canvas id="chartWeeklyMinutes" ></canvas>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card p-3">
      <div class="fw-bold mb-2">주간 소모 칼로리 목표 대비 실적</div>
      <canvas id="chartWeeklyBurned" ></canvas>
    </div>
  </div>
</div> -->

@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let mode = 'month';
let chartTrend, chartWeekly, chartWeeklyMinutes, chartWeeklyBurned,chartAvgMinutes, chartTypeDonut;


async function loadStats() {
  const res = await fetch(`{{ route('stats.data') }}?mode=${mode}`, { headers: { "Accept": "application/json" }});
  const data = await res.json();

  // KPI
document.getElementById('kpiTotalMinutes').textContent = `${data.kpi.totalMinutes}분`;
document.getElementById('kpiTotalBurned').textContent  = `${data.kpi.totalBurned.toLocaleString()} kcal`;
document.getElementById('kpiWorkoutCount').textContent = `${data.kpi.workoutCount}회`;
document.getElementById('kpiAvgIntake').textContent    = `${data.kpi.avgDailyIntake.toLocaleString()} kcal`;


  // Trend Chart
  const tLabels = data.charts.trend.labels;
  const tData   = data.charts.trend.data;

  if (chartTrend) chartTrend.destroy();
  chartTrend = new Chart(document.getElementById('chartTrend'), {
    type: 'line',
    data: { labels: tLabels, datasets: [{ label: '운동 횟수', data: tData, fill: true }] },
    options: { responsive:true, plugins:{ legend:{ display:false } } }
  });

  // Weekly goal vs actual
  if (chartWeekly) chartWeekly.destroy();
  chartWeekly = new Chart(document.getElementById('chartWeekly'), {
    type: 'bar',
    data: {
      labels: data.charts.weeklyGoal.labels,
      datasets: [
        { label: '목표', data: data.charts.weeklyGoal.goal },
        { label: '실적', data: data.charts.weeklyGoal.actual }
      ]
    },
    options: { responsive:true }
  });
  

  /* =========================
     (C) 평균 운동 시간 추이
  ========================= */
  if (chartAvgMinutes) chartAvgMinutes.destroy();
  chartAvgMinutes = new Chart(
    document.getElementById('chartAvgMinutes'),
    {
      type: 'line',
      data: {
        labels: data.charts.avgMinutesTrend.labels,
        datasets: [{
          label: '평균 시간(분)',
          data: data.charts.avgMinutesTrend.data,
          fill: false
        }]
      },
      options: { responsive: true }
    }
  );

 // (D) 운동 종류별 분포 (도넛)
const dist = data.charts.typeDist || [];
const dLabels = dist.map(x => x.label);
const dData   = dist.map(x => x.count);

if (chartTypeDonut) chartTypeDonut.destroy();
chartTypeDonut = new Chart(document.getElementById('chartTypeDonut'), {
  type: 'doughnut',
  data: {
    labels: dLabels,
    datasets: [{
      data: dData
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { position: 'bottom' }
    },
    cutout: '65%' // 도넛 두께
  }
});


}

document.querySelectorAll('.btnMode').forEach(btn=>{
  btn.addEventListener('click', ()=>{
    mode = btn.dataset.mode;

    document.querySelectorAll('.btnMode').forEach(b=>{
      b.classList.remove('btn-primary');
      b.classList.add('btn-outline-secondary');
    });
    btn.classList.remove('btn-outline-secondary');
    btn.classList.add('btn-primary');

    loadStats();
  });
});

loadStats();
</script>
@endpush
