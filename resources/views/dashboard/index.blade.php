@extends('layout')

@section('title', '대시보드')

@section('content')


    {{-- 여기부터 네가 붙인 본문 --}}
    <div class="container-fluid py-4">


    <h2>안녕하세요, {{ $userName }}님! 👋</h2>
    <p>     오늘도 건강한 하루를 시작해볼까요?</p>


      <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-capitalize font-weight-bold">오늘 소모 칼로리:</p>
                    <h5 class="font-weight-bolder mb-0">
                     {{ $todayBurned }} kcal
                      <span class="text-success text-sm font-weight-bolder">@php $p = $burnedPct; @endphp
<span class="{{ $p >= 0 ? 'text-success' : 'text-danger' }} text-sm font-weight-bolder">
  {{ $p >= 0 ? '+' : '' }}{{ $p }}%
</span>
</span>
                    </h5>
                  </div>
                </div>
                <div class="col-4 text-end">
                  <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                    <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-capitalize font-weight-bold">오늘 총 운동 시간:</p>
                    <h5 class="font-weight-bolder mb-0">
                      {{ $todayDuration }} 분
                      <span class="text-success text-sm font-weight-bolder">@php $p = $durationPct; @endphp
<span class="{{ $p >= 0 ? 'text-success' : 'text-danger' }} text-sm font-weight-bolder">
  {{ $p >= 0 ? '+' : '' }}{{ $p }}%
</span>
</span>
                    </h5>
                  </div>
                </div>
                <div class="col-4 text-end">
                  <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                    <i class="ni ni-world text-lg opacity-10" aria-hidden="true"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-capitalize font-weight-bold">주간 운동 횟수:</p>
                    <h5 class="font-weight-bolder mb-0">
                      {{ $weekWorkoutCount }} 회
                      <span class="text-danger text-sm font-weight-bolder">@php $p = $weekCntPct; @endphp
<span class="{{ $p >= 0 ? 'text-success' : 'text-danger' }} text-sm font-weight-bolder">
  {{ $p >= 0 ? '+' : '' }}{{ $p }}%
</span>
</span>
                    </h5>
                  </div>
                </div>
                <div class="col-4 text-end">
                  <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                    <i class="ni ni-paper-diploma text-lg opacity-10" aria-hidden="true"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-capitalize font-weight-bold">오늘 섭취 칼로리:</p>
                    <h5 class="font-weight-bolder mb-0">
                      {{ $todayIntake }} kcal
                      <span class="text-success text-sm font-weight-bolder">@php $p = $intakePct; @endphp
<span class="{{ $p >= 0 ? 'text-success' : 'text-danger' }} text-sm font-weight-bolder">
  {{ $p >= 0 ? '+' : '' }}{{ $p }}%
</span>
</span>
                    </h5>
                  </div>
                </div>
                <div class="col-4 text-end">
                  <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                    <i class="ni ni-cart text-lg opacity-10" aria-hidden="true"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>


      @php $weeksCount = count($weeks); @endphp

{{-- ✅ 1년치 캘린더 히트맵(깃허브 잔디) --}}
<div class="row mt-3">
  <div class="col-12">
    <div class="card p-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="fw-bold">연간 운동 히트맵</div>
        <div class="text-muted small">분 단위</div>
      </div>

      <div class="heatmap-wrap">
        {{-- 월 라벨 --}}
       <div class="heatmap-months" style="grid-template-columns: repeat({{ $weeksCount }}, 1fr);">

          @foreach($monthLabels as $m)
            <div class="hm-month">{{ $m }}</div>
          @endforeach
        </div>

        {{-- 본체: 열=주, 행=요일(7) --}}
       <div class="heatmap-grid" style="grid-template-columns: repeat({{ $weeksCount }}, 1fr);">

          @foreach($weeks as $week)
            <div class="hm-week">
              @for($i=0; $i<7; $i++)
                @php
                  $cell = $week[$i] ?? null;
                @endphp

                @if($cell)
                  <div class="hm-day {{ $cell['inRange'] ? '' : 'hm-out' }}"
                    style="background: {{ $cell['color'] }};"
                    title="{{ $cell['date'] }} · {{ $cell['minutes'] }}분"
                  ></div>
                @else
                  <div class="hm-day hm-out" style="background:#ebedf0;" title=""></div>
                @endif
              @endfor
            </div>
          @endforeach
        </div>

        {{-- 범례 --}}
        <div class="heatmap-legend">
          <span class="text-muted small me-2">Less</span>
          <span class="hm-legend" style="background:#ebedf0"></span>
          <span class="hm-legend" style="background:#9be9a8"></span>
          <span class="hm-legend" style="background:#40c463"></span>
          <span class="hm-legend" style="background:#30a14e"></span>
          <span class="hm-legend" style="background:#216e39"></span>
          <span class="text-muted small ms-2">More</span>
        </div>
      </div>

      
    </div>
  </div>
</div>
<div class="row mt-4">
  {{-- 왼쪽: 이번주 트렌드 --}}
  <div class="col-lg-7 mb-lg-0 mb-4">
    <div class="card h-100">
      <div class="card-header pb-0">
        <h6 class="mb-0">최근 7일 트렌드</h6>
        <p class="text-sm text-muted mb-0">운동/식단 흐름을 한눈에</p>
      </div>
      <div class="card-body p-3">
        <div class="chartBox">
  <canvas id="chart-week-mini"></canvas>
</div>

      </div>
    </div>
  </div>

  {{-- 오른쪽: 오늘 리듬(타임라인 + 상태 배지 + 아이콘) --}}
<div class="col-lg-5">
  <div class="card h-100">
    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
      <div>
        <h6 class="mb-0">오늘의 타임라인</h6>
        <p class="text-sm text-muted mb-0">차트 없이 흐름으로 보기</p>
      </div>
      <div class="pulse-dot" title="LIVE"></div>
    </div>

    <div class="card-body p-3">

      {{-- 상태 배지 --}}
      <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach($badges as $b)
          <span class="badge badge-soft-{{ $b['tone'] }}">{{ $b['text'] }}</span>
        @endforeach
      </div>

      {{-- 타임라인 --}}
      <div class="timeline">
        @foreach($timeline as $t)
          <div class="tl-row">
            <div class="tl-left">
              <div class="tl-icon">{{ $t['icon'] }}</div>
              <div class="tl-meta">
                <div class="tl-slot">
                  {{ $t['slot'] }}
                  <span class="tl-count">{{ $t['count'] }}</span>
                </div>
                <div class="tl-hint">{{ $t['hint'] }}</div>
              </div>
            </div>

            <div class="tl-right">
              @if($t['count'] === 0)
                <div class="tl-empty">기록 없음</div>
              @else
                @foreach($t['items'] as $it)
                  <div class="tl-item tl-{{ $it['type'] }}">
                    <div class="tl-emoji">{{ $it['emoji'] }}</div>
                    <div class="tl-text">
                      <div class="tl-title">{{ $it['title'] }}</div>
                      <div class="tl-sub">{{ $it['sub'] }}</div>
                    </div>
                  </div>
                @endforeach
              @endif
            </div>
          </div>
        @endforeach
      </div>

     
    </div>
  </div>
</div>




    </div>
@endsection

  <!-- {{-- ChartJS --}}
  <script src="/softui/js/plugins/chartjs.min.js"></script> -->
@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const labels7 = @json($labels7);
const weekMinutes = @json($weekMinutes);
const weekBurned  = @json($weekBurned);
const weekIntake  = @json($weekIntake);

const ctx = document.getElementById('chart-week-mini');
if(ctx){
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels7,
      datasets: [
        { label: '운동(분)', data: weekMinutes, tension: 0.35 },
        { label: '소모(kcal)', data: weekBurned, tension: 0.35 },
        { label: '섭취(kcal)', data: weekIntake, tension: 0.35 },
      ]
    },
    options: {
      responsive: true,
       maintainAspectRatio: false,  
      plugins: { legend: { position: 'bottom' } }
    }
  });
}
</script>
  <script>
    var ctx = document.getElementById("chart-bars");
    if (ctx) {
      ctx = ctx.getContext("2d");
      new Chart(ctx, {
        type: "bar",
        data: {
          labels: ["Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
          datasets: [{
            label: "Sales",
            tension: 0.4,
            borderWidth: 0,
            pointRadius: 0,
            backgroundColor: "#fff",
            data: [450,200,100,220,500,100,400,230,500],
            maxBarThickness: 6
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } }
        }
      });
    }

    var ctx2 = document.getElementById("chart-line");
    if (ctx2) {
      ctx2 = ctx2.getContext("2d");

      var gradientStroke1 = ctx2.createLinearGradient(0, 230, 0, 50);
      gradientStroke1.addColorStop(1, 'rgba(253,235,173,0.4)');
      gradientStroke1.addColorStop(0.2, 'rgba(245,57,57,0.0)');
      gradientStroke1.addColorStop(0, 'rgba(255,214,61,0)');

      var gradientStroke2 = ctx2.createLinearGradient(0, 230, 0, 50);
      gradientStroke2.addColorStop(1, 'rgba(20,23,39,0.4)');
      gradientStroke2.addColorStop(0.2, 'rgba(245,57,57,0.0)');
      gradientStroke2.addColorStop(0, 'rgba(255,214,61,0)');

      new Chart(ctx2, {
        type: "line",
        data: {
          labels: ["Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
          datasets: [
            {
              label: "Mobile apps",
              tension: 0.4,
              borderWidth: 3,
              pointRadius: 0,
              borderColor: "#fbcf33",
              backgroundColor: gradientStroke1,
              data: [50,40,300,220,500,250,400,230,500]
            },
            {
              label: "Websites",
              tension: 0.4,
              borderWidth: 3,
              pointRadius: 0,
              borderColor: "#f53939",
              backgroundColor: gradientStroke2,
              data: [30,90,40,140,290,290,340,230,400]
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } }
        }
      });
    }
  </script>
@endpush