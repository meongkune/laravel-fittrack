<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>@yield('title', 'FitTrack Pro')</title>

  {{-- Soft UI CSS --}}
  <link rel="stylesheet" href="{{ asset('softui/css/nucleo-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('softui/css/nucleo-svg.css') }}">
  <link rel="stylesheet" href="{{ asset('softui/css/soft-ui-dashboard.css') }}">

  @stack('css')
  <style>
    .chartBox{
  height: 100%;
  min-height: 280px;   /* 기본 최소 높이(원하면 조절) */
}
#chart-week-mini{
  width: 100% !important;
  height: 100% !important;
}

   .heatmap-wrap { overflow: hidden; } /* 스크롤 없애고 꽉 채움 */

.heatmap-months{
  display:grid;
  gap: 4px;
  margin-bottom: 6px;
}

.heatmap-grid{
  display:grid;
  gap: 4px;
  width: 100%;
}

.hm-week{
  display:grid;
  grid-template-rows: repeat(7, 1fr); /* 세로도 비율 */
  gap: 4px;
}

/* ✅ 셀은 “정사각형” 유지: 가로폭에 맞춰 자동으로 커짐 */
.hm-day{
  width: 100%;
  aspect-ratio: 1 / 1;
  border-radius: 3px;
}

.hm-out{ opacity: 0.25; }

  .heatmap-legend { display:flex; align-items:center; justify-content:flex-end; gap:6px; margin-top:10px; }
  .hm-legend { width: 12px; height: 12px; border-radius: 3px; display:inline-block; }


.pulse-dot{
    width:10px;height:10px;border-radius:50%;
    background:#2dce89; position:relative;
    box-shadow:0 0 0 0 rgba(45,206,137,.7);
    animation:pulse 1.6s infinite;
  }
  @keyframes pulse{
    0%{ box-shadow:0 0 0 0 rgba(45,206,137,.7); }
    70%{ box-shadow:0 0 0 10px rgba(45,206,137,0); }
    100%{ box-shadow:0 0 0 0 rgba(45,206,137,0); }
  }

  .badge[class*="badge-soft-"]{ padding:.45rem .6rem; border-radius:999px; font-weight:600; letter-spacing:.3px; }
  .badge-soft-primary{ background:rgba(94,114,228,.12); color:#5e72e4; }
  .badge-soft-success{ background:rgba(45,206,137,.12); color:#2dce89; }
  .badge-soft-warning{ background:rgba(251,99,64,.12); color:#fb6340; }
  .badge-soft-danger{ background:rgba(245,54,92,.12); color:#f5365c; }
  .badge-soft-info{ background:rgba(17,205,239,.12); color:#11cdef; }
  .badge-soft-secondary{ background:rgba(108,117,125,.12); color:#6c757d; }

  .timeline{ display:flex; flex-direction:column; gap:10px; }
  .tl-row{
    padding:10px 12px;
    border:1px solid rgba(0,0,0,.06);
    border-radius:14px;
    transition:transform .15s ease, box-shadow .15s ease;
    background:#fff;
  }
  .tl-row:hover{ transform:translateY(-2px); box-shadow:0 10px 30px rgba(0,0,0,.06); }

  .tl-left{ display:flex; align-items:center; gap:10px; margin-bottom:8px; }
  .tl-icon{ width:36px; height:36px; border-radius:12px; display:flex; align-items:center; justify-content:center; background:rgba(0,0,0,.04); font-size:18px; }
  .tl-slot{ font-weight:700; }
  .tl-count{ margin-left:6px; font-size:12px; padding:2px 8px; border-radius:999px; background:rgba(0,0,0,.06); color:#333; }
  .tl-hint{ font-size:12px; color:#8898aa; margin-top:2px; }

  .tl-right{ display:flex; flex-direction:column; gap:8px; }
  .tl-empty{ font-size:12px; color:#adb5bd; padding:10px 12px; border-radius:12px; background:rgba(0,0,0,.03); }

  .tl-item{
    display:flex; gap:10px; align-items:flex-start;
    padding:10px 12px; border-radius:12px;
    background:rgba(0,0,0,.02);
  }
  .tl-workout{ background:rgba(94,114,228,.08); }
  .tl-diet{ background:rgba(45,206,137,.08); }

  .tl-emoji{ font-size:18px; line-height:1; margin-top:2px; }
  .tl-title{ font-weight:700; font-size:14px; }
  .tl-sub{ font-size:12px; color:#67748e; margin-top:2px; }


    </style>
</head>

<body class="bg-gray-100">

  {{-- ✅ 상단바(공통) --}}
  <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container-fluid px-4">

      {{-- 로고/브랜드 --}}
      <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
        <div class="icon icon-shape icon-sm shadow border-radius-md bg-gradient-primary text-center">
          <i class="ni ni-atom text-white opacity-10"></i>
        </div>
        <div class="d-flex flex-column lh-1">
          <span class="fw-bold">FitTrack Pro</span>
          <small class="text-muted">운동 & 식단 관리</small>
        </div>
      </a>

      {{-- 메뉴 --}}
      <ul class="navbar-nav mx-auto gap-3">

@php $isAdmin = (int)session('rank') === 1; @endphp

@if($isAdmin)
<li class="nav-item">
  <a class="nav-link" href="{{ route('admin.users') }}">회원 관리</a>
  </li>
        <li class="nav-item">
  <a class="nav-link" href="{{ route('admin.exercises') }}">운동 종류 관리</a>
   </li>

@else

        <li class="nav-item">
      <a class="nav-link {{ request()->is('profile') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
       개인정보
        </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold text-primary' : '' }}"
             href="{{ route('dashboard') }}">대시보드</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('workouts.*') ? 'active fw-bold text-primary' : '' }}"
             href="{{ route('workouts.index') }}">운동 기록</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('meals.*') ? 'active fw-bold text-primary' : '' }}"
             href="{{ route('meals.index') }}">식단 관리</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('stats.*') ? 'active fw-bold text-primary' : '' }}"
             href="{{ route('stats.index') }}">통계</a>
        </li>
@endif

      </ul>

      {{-- 우측 아이콘/유저 --}}
      <div class="d-flex align-items-center gap-3">
        <a href="javascript:;" class="text-secondary">
          <i class="ni ni-bell-55"></i>
        </a>

        <div class="dropdown">
          <a class="d-flex align-items-center gap-2 text-decoration-none"
             href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="small text-muted">  {{ \App\Models\Account::find(session('aid'))?->name }}</span>
            <div class="avatar avatar-sm bg-gradient-primary border-radius-md d-flex align-items-center justify-content-center">
              <i class="ni ni-single-02 text-white"></i>
            </div>
          </a>

          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <form method="get" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item">Sign Out</button>
              </form>
            </li>
          </ul>
        </div>
      </div>

    </div>
  </nav>

  {{-- ✅ 여기부터 페이지마다 바뀌는 영역 --}}
  <main class="container-fluid px-4 py-4">
    @yield('content')
  </main>

  {{-- 공통 JS (중복 로딩 금지) --}}
  <script src="{{ asset('softui/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('softui/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('softui/js/soft-ui-dashboard.min.js') }}"></script>
<script src="{{ asset('softui/js/plugins/chartjs.min.js') }}"></script>
  @stack('js')
</body>
</html>
