@extends('layout')
@section('title','개인정보')

@section('content')
<div class="container-fluid">

  <div class="page-header min-height-300 border-radius-xl mt-4"
      style="background-image: url('{{ asset('softui/img/curved-images/curved0.jpg') }}'); background-position-y: 50%;">
    <span class="mask bg-gradient-primary opacity-6"></span>
  </div>

  <div class="card card-body blur shadow-blur mx-4 mt-n6">
    <div class="row gx-4">
      <div class="col-auto">
        <div class="avatar avatar-xl position-relative">
          @php
            $photoUrl = $user->profile_photo_path
              ? asset('storage/'.$user->profile_photo_path)
              : asset('softui/img/bruce-mars.jpg'); // 기본 이미지
          @endphp
          <img src="{{ $photoUrl }}" class="w-100 border-radius-lg shadow-sm" alt="profile">

          {{-- 사진 업로드 버튼(파일 선택) --}}
          <label for="photo" class="btn btn-sm btn-icon-only bg-gradient-light position-absolute bottom-0 end-0 mb-n2 me-n2" style="cursor:pointer;">
            <i class="fa fa-pen top-0" data-bs-toggle="tooltip" title="Edit Image"></i>
          </label>
        </div>
      </div>

      <div class="col-auto my-auto">
        <div class="h-100">
          <h5 class="mb-1">{{ $user->name }}</h5>
          <p class="mb-0 font-weight-bold text-sm">{{ $user->email }}</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 my-sm-auto ms-sm-auto me-sm-0 mx-auto mt-3">
        {{-- 여기 탭은 “그대로 두기” 가능. 일단은 장식용으로 놔도 됨 --}}
      </div>
    </div>
  </div>

  <div class="container-fluid py-4">
    <div class="card">
      <div class="card-header pb-0 px-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0">개인정보</h6>
        @if(session('ok'))
          <span class="badge bg-success">{{ session('ok') }}</span>
        @endif
      </div>

      <div class="card-body pt-4 p-3">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
          @csrf

          {{-- 숨겨진 파일 input (위 펜 아이콘 누르면 열림) --}}
          <input id="photo" name="photo" type="file" class="d-none" accept="image/*"
                 onchange="document.getElementById('photoHint').textContent=this.files[0]?.name ?? '';">
          <div class="text-sm text-muted mb-3" id="photoHint"></div>
          @error('photo') <div class="text-danger small mb-2">{{ $message }}</div> @enderror


<div class="row">
  <div class="col-md-4">
    <div class="form-group">
      <label class="form-control-label">아이디</label>
      <input class="form-control" type="text" value="{{ $user->uid }}" readonly>
    </div>
  </div>

  <div class="col-md-4">
    <div class="form-group">
      <label class="form-control-label">이름</label>
      <input name="name" class="form-control" type="text" value="{{ old('name',$user->name) }}">
      @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
  </div>

  <div class="col-md-4">
    <div class="form-group">
      <label class="form-control-label">이메일</label>
      <input name="email" class="form-control" type="email" value="{{ old('email',$user->email) }}">
      @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="form-group">
      <label class="form-control-label">전화번호</label>
      <input name="phone" class="form-control" type="text"
             value="{{ old('phone',$user->phone) }}" placeholder="010-0000-0000">
      @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group">
      <label class="form-control-label">성별</label>
      @php $g = old('gender', $user->gender); @endphp
      <select name="gender" class="form-control">
        <option value="" {{ $g==='' || $g===null ? 'selected' : '' }}>선택안함</option>
        <option value="남" {{ $g==='남' ? 'selected' : '' }}>남</option>
        <option value="여" {{ $g==='여' ? 'selected' : '' }}>여</option>
      </select>
      @error('gender') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="form-group">
      <label class="form-control-label">키(cm)</label>
      <input name="height" class="form-control" type="number"
             value="{{ old('height',$user->height) }}" placeholder="예: 175">
      @error('height') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group">
      <label class="form-control-label">몸무게(kg)</label>
      <input name="weight" class="form-control" type="number"
             value="{{ old('weight',$user->weight) }}" placeholder="예: 70">
      @error('weight') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
  </div>
</div>

<hr class="horizontal dark my-4">

<h6 class="mb-3">목표 설정</h6>

<div class="row g-3">

  {{-- 주간 목표 카드 --}}
  <div class="col-lg-6">
    <div class="card border shadow-xs h-100">
      <div class="card-body">
        <div class="d-flex align-items-center mb-2">
          <div class="icon icon-shape icon-sm bg-gradient-primary shadow text-center border-radius-md me-2">
            <i class="ni ni-chart-bar-32 text-white text-sm opacity-10"></i>
          </div>
          <div class="fw-bold">주간 목표</div>
        </div>

        <div class="row">
          <div class="col-md-4">
            <label class="form-control-label">운동 횟수</label>
            <input class="form-control" type="number" min="0"
                   name="goal_weekly_workouts"
                   value="{{ old('goal_weekly_workouts', $user->goal_weekly_workouts) }}">
          </div>
          <div class="col-md-4">
            <label class="form-control-label">운동 시간(분)</label>
            <input class="form-control" type="number" min="0"
                   name="goal_weekly_minutes"
                   value="{{ old('goal_weekly_minutes', $user->goal_weekly_minutes) }}">
          </div>
          <div class="col-md-4">
            <label class="form-control-label">소모 kcal</label>
            <input class="form-control" type="number" min="0"
                   name="goal_weekly_burned_kcal"
                   value="{{ old('goal_weekly_burned_kcal', $user->goal_weekly_burned_kcal) }}">
          </div>
        </div>

        <div class="text-muted small mt-2">통계 화면의 “주간 목표 대비 실적” 그래프에 바로 반영돼.</div>
      </div>
    </div>
  </div>

  {{-- 일일 목표 카드 --}}
  <div class="col-lg-6">
    <div class="card border shadow-xs h-100">
      <div class="card-body">
        <div class="d-flex align-items-center mb-2">
          <div class="icon icon-shape icon-sm bg-gradient-success shadow text-center border-radius-md me-2">
            <i class="ni ni-apple text-white text-sm opacity-10"></i>
          </div>
          <div class="fw-bold">일일 목표</div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <label class="form-control-label">섭취 kcal</label>
            <input class="form-control" type="number" min="0"
                   name="goal_daily_kcal"
                   value="{{ old('goal_daily_kcal', $user->goal_daily_kcal) }}">
          </div>
          <div class="col-md-6">
            <label class="form-control-label">단백질(g)</label>
            <input class="form-control" type="number" min="0"
                   name="goal_daily_protein_g"
                   value="{{ old('goal_daily_protein_g', $user->goal_daily_protein_g) }}">
          </div>
        </div>

        <div class="row mt-2">
          <div class="col-md-6">
            <label class="form-control-label">탄수화물(g)</label>
            <input class="form-control" type="number" min="0"
                   name="goal_daily_carbs_g"
                   value="{{ old('goal_daily_carbs_g', $user->goal_daily_carbs_g) }}">
          </div>
          <div class="col-md-6">
            <label class="form-control-label">지방(g)</label>
            <input class="form-control" type="number" min="0"
                   name="goal_daily_fat_g"
                   value="{{ old('goal_daily_fat_g', $user->goal_daily_fat_g) }}">
          </div>
        </div>

        <div class="text-muted small mt-2">식단 화면 상단 “오늘 섭취 현황”이 목표 대비로 보기 좋아져.</div>
      </div>
    </div>
  </div>

</div>

          <div class="d-flex justify-content-end">
            <button type="submit" class="btn bg-gradient-dark btn-md mt-2">Save Changes</button>
          </div>
        </form>

      </div>
    </div>
  </div>

</div>
@endsection
