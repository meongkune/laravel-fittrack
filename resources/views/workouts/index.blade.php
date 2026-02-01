@extends('layout')
@section('title','운동 기록')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
  <div>
    <h3 class="mb-1">운동 기록📝</h3>
    <p class="text-muted mb-0">나의 운동 기록을 관리하고 확인하세요</p>
  </div>

  <button id="btnToggleForm" class="btn btn-dark">
    + 운동 추가
  </button>
</div>

{{-- ✅ 페이지 안에서 열리는 추가 폼 --}}
<div id="createBox" class="card mb-4" style="display:none;">
  <div class="card-body">
    <h6 class="mb-2">새 운동 기록 추가</h6>
    <p class="text-muted mb-3">운동 세부 정보를 입력하세요</p>

    <form id="workoutForm">
      @csrf

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">운동 날짜</label>
          <input type="date" name="date" class="form-control" value="{{ $today }}">
        </div>

         {{-- 운동 종류 (exercises 테이블에서 선택) --}}
    <div class="col-md-6 mb-3">
      <label class="form-label">운동 종류</label>
      <select name="exercise_id" class="form-control" required>
        <option value="">운동 선택</option>
        @foreach($exercises as $ex)
          <option value="{{ $ex->id }}">{{ $ex->name }}</option>
        @endforeach
      </select>
    </div>

    {{-- ✅ 운동 이름 (직접 입력) --}}
    <div class="col-md-6 mb-3">
      <label class="form-label">운동 이름</label>
      <input type="text" name="exercise_name" class="form-control" placeholder="예: 벤치프레스, 러닝" required>
    </div>


        <div class="col-md-6 mb-3">
          <label class="form-label">운동 시간(분)</label>
          <input type="number" name="duration_min" class="form-control" value="30">
        </div>

<div class="col-md-6 mb-3" data-field="burned_kcal">
  <label class="form-label">소모 칼로리(kcal)</label>
  <input type="number" name="burned_kcal" class="form-control" value="200">
</div>

<div class="col-md-6 mb-3" data-field="sets">
  <label class="form-label">세트 수</label>
  <input type="number" name="sets" class="form-control">
</div>
<div class="col-md-6 mb-3" data-field="reps">
  <label class="form-label">반복 횟수</label>
  <input type="number" name="reps" class="form-control">
</div>
<div class="col-md-6 mb-3" data-field="weight_kg">
  <label class="form-label">무게(kg)</label>
  <input type="number" step="0.1" name="weight_kg" class="form-control">
</div>

<div class="col-md-6 mb-3" data-field="distance_km">
  <label class="form-label">거리(km)</label>
  <input type="number" step="0.1" name="distance_km" class="form-control">
</div>

        <div class="col-12 mb-3">
          <label class="form-label">메모</label>
          <input type="text" name="memo" class="form-control">
        </div>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-dark flex-grow-1" type="submit">저장하기</button>
        <button class="btn btn-light" type="button" id="btnCancel">취소</button>
      </div>
    </form>
  </div>
</div>

{{-- ✅ 날짜별 그룹 출력 --}}
<div id="groupContainer">
@foreach($grouped as $date => $rows)
  @php
    $sumMin = $rows->sum('duration_min');
    $sumKcal = $rows->sum('burned_kcal');
  @endphp

  <div class="card mb-4 workout-day" data-date="{{ $date }}">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
          <div class="fw-bold">{{ \Carbon\Carbon::parse($date)->format('Y년 n월 j일') }}</div>
          <div class="text-muted small day-sum">
            총 {{ $sumMin }}분 · {{ $sumKcal }} kcal
          </div>
        </div>
        <span class="badge bg-light text-dark day-count">{{ $rows->count() }}개 운동</span>
      </div>

      <div class="d-flex flex-column gap-3">
        @foreach($rows as $w)
          <div class="border rounded p-3 d-flex justify-content-between align-items-center workout-item" data-id="{{ $w->id }}">
            <div>
              <div class="fw-bold">
  {{ $w->exercise_name }}
  <span class="badge bg-light text-dark ms-2">
    {{ $w->exercise?->name ?? ('#'.$w->exercise_id) }}
  </span>
</div>


              <div class="text-muted small">
                {{ $w->duration_min }}분 · {{ $w->burned_kcal }} kcal
                @if($w->sets) · {{ $w->sets }}세트 @endif
                @if($w->reps) × {{ $w->reps }}회 @endif
                @if($w->distance_km) · {{ $w->distance_km }} km @endif
              </div>
            </div>
<div class="d-flex gap-2">
  <button class="btn btn-sm btn-outline-secondary btn-edit" type="button">✎</button>
  <button class="btn btn-sm btn-outline-danger btn-del" type="button">🗑</button>
</div>

          </div>
        @endforeach
      </div>

    </div>
  </div>
@endforeach
</div>

<template id="editTpl">
  <div class="border rounded p-3 bg-light edit-box">
    <div class="row g-2">
      <div class="col-md-4">
        <label class="form-label small mb-1">운동 종류</label>
        <select name="exercise_id" class="form-control form-control-sm">
          @foreach($exercises as $ex)
            <option value="{{ $ex->id }}">{{ $ex->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label small mb-1">운동 이름</label>
        <input type="text" name="exercise_name" class="form-control form-control-sm">
      </div>

      <div class="col-md-4">
        <label class="form-label small mb-1">날짜</label>
        <input type="date" name="date" class="form-control form-control-sm">
      </div>

      <div class="col-md-3">
        <label class="form-label small mb-1">시간(분)</label>
        <input type="number" name="duration_min" class="form-control form-control-sm">
      </div>
      <div class="col-md-3">
        <label class="form-label small mb-1">kcal</label>
        <input type="number" name="burned_kcal" class="form-control form-control-sm">
      </div>
      <div class="col-md-2">
        <label class="form-label small mb-1">세트</label>
        <input type="number" name="sets" class="form-control form-control-sm">
      </div>
      <div class="col-md-2">
        <label class="form-label small mb-1">횟수</label>
        <input type="number" name="reps" class="form-control form-control-sm">
      </div>
      <div class="col-md-2">
        <label class="form-label small mb-1">거리(km)</label>
        <input type="number" step="0.1" name="distance_km" class="form-control form-control-sm">
      </div>

      <div class="col-12">
        <label class="form-label small mb-1">메모</label>
        <input type="text" name="memo" class="form-control form-control-sm">
      </div>
    </div>

    <div class="d-flex gap-2 mt-3">
      <button type="button" class="btn btn-sm btn-dark btn-save">저장</button>
      <button type="button" class="btn btn-sm btn-outline-secondary btn-cancel">취소</button>
    </div>
  </div>
</template>



@endsection

@push('js')
<script>
  const toggleBtn = document.getElementById('btnToggleForm');
  const createBox = document.getElementById('createBox');
  const cancelBtn = document.getElementById('btnCancel');
  const form = document.getElementById('workoutForm');
  const groupContainer = document.getElementById('groupContainer');

  toggleBtn.addEventListener('click', () => {
    createBox.style.display = (createBox.style.display === 'none') ? 'block' : 'none';
  });
  cancelBtn.addEventListener('click', () => createBox.style.display = 'none');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const fd = new FormData(form);

    const res = await fetch("{{ route('workouts.store') }}", {
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": "{{ csrf_token() }}",
        "Accept": "application/json"
      },
      body: fd
    });

    if (!res.ok) {
      alert("저장 실패");
      return;
    }

    const saved = await res.json();

    const exName = form.querySelector('input[name="exercise_name"]').value;
const exTypeText = form.querySelector('select[name="exercise_id"] option:checked').textContent;

    // ✅ 저장 성공하면 화면에 즉시 반영
    // (date가 문자열로 오니까 그대로 사용)
    const date = fd.get('date');

    // 날짜 카드가 있으면 그 안에 추가, 없으면 새로 생성
    let dayCard = document.querySelector(`.workout-day[data-date="${date}"]`);
    if (!dayCard) {
      dayCard = document.createElement('div');
      dayCard.className = 'card mb-4 workout-day';
      dayCard.dataset.date = date;
      dayCard.innerHTML = `
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div>
        <div class="fw-bold">${date}</div>
        <div class="text-muted small day-sum">총 0분 · 0 kcal</div>
      </div>
      <span class="badge bg-light text-dark day-count">0개 운동</span>
    </div>
    <div class="d-flex flex-column gap-3 workout-list"></div>
  </div>
`;

      groupContainer.prepend(dayCard);
    }

    const list = dayCard.querySelector('.workout-list') || dayCard.querySelector('.d-flex.flex-column');
    const item = document.createElement('div');
    item.className = 'border rounded p-3 d-flex justify-content-between align-items-center workout-item';
    item.dataset.id = saved.id;
item.innerHTML = `
  <div>
    <div class="fw-bold">
      ${exName}
      <span class="badge bg-light text-dark ms-2">${exTypeText}</span>
    </div>
    <div class="text-muted small">
      ${saved.duration_min ?? 0}분 · ${saved.burned_kcal ?? 0} kcal
      ${saved.sets ? ` · ${saved.sets}세트` : ''}
      ${saved.reps ? ` × ${saved.reps}회` : ''}
      ${saved.distance_km ? ` · ${saved.distance_km} km` : ''}
    </div>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-sm btn-outline-secondary btn-edit" type="button">✎</button>
    <button class="btn btn-sm btn-outline-danger btn-del" type="button">🗑</button>
  </div>
`;


    list.prepend(item);

    // ✅ 헤더(총합/개수) 실시간 갱신
const sumEl = dayCard.querySelector('.day-sum');
const countEl = dayCard.querySelector('.day-count');

const addMin = parseInt(saved.duration_min ?? 0, 10) || 0;
const addKcal = parseInt(saved.burned_kcal ?? 0, 10) || 0;

// 현재 표시값에서 숫자만 뽑기 (총 10분 · 200 kcal 형태)
const prevText = sumEl ? sumEl.textContent : '';
const prevMin = parseInt((prevText.match(/총\s*(\d+)분/) || [0,0])[1], 10) || 0;
const prevKcal = parseInt((prevText.match(/·\s*(\d+)\s*kcal/) || [0,0])[1], 10) || 0;

if (sumEl) sumEl.textContent = `총 ${prevMin + addMin}분 · ${prevKcal + addKcal} kcal`;

const prevCount = parseInt((countEl?.textContent.match(/(\d+)개/) || [0,0])[1], 10) || 0;
if (countEl) countEl.textContent = `${prevCount + 1}개 운동`;


    form.reset();
    createBox.style.display = 'none';
  });
</script>
<script>
  // ... (너의 기존 코드 위에 선언된 변수들은 그대로)

  // ✅ 공통: 숫자만 뽑기
  const num = (v) => {
    const n = parseFloat(v);
    return Number.isFinite(n) ? n : 0;
  };

  // ✅ 리스트 컨테이너에서 버튼 클릭을 한 번에 처리 (동적 생성 대응)
  groupContainer.addEventListener('click', async (e) => {
    const item = e.target.closest('.workout-item');
    if (!item) return;

    const id = item.dataset.id;

    // --------------------
    // 1) 삭제(🗑)
    // --------------------
    if (e.target.closest('.btn-del')) {
      if (!confirm('이 기록을 삭제할까요?')) return;

      const res = await fetch(`{{ url('/workouts') }}/${id}`, {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': "{{ csrf_token() }}",
          'Accept': 'application/json'
        }
      });

      if (!res.ok) {
        alert('삭제 실패');
        return;
      }

      // 화면에서 제거
      const dayCard = item.closest('.workout-day');
      item.remove();

      // ✅ 헤더(총합/개수) 다시 계산
      recalcDayHeader(dayCard);

      // 운동이 0개면 그 날짜 카드 자체를 지움
      if (dayCard.querySelectorAll('.workout-item').length === 0) dayCard.remove();

      return;
    }

    // --------------------
    // 2) 수정(✎) : 인라인 편집
    // --------------------
    if (e.target.closest('.btn-edit')) {
      // 이미 편집중이면 닫기
      const existing = item.querySelector('.edit-box');
      if (existing) {
        existing.remove();
        return;
      }

      // 다른 아이템에 열린 edit-box 닫기(원하면 제거)
      document.querySelectorAll('.edit-box').forEach(x => x.remove());

      // 템플릿 복제해서 붙이기
      const tpl = document.getElementById('editTpl');
      const box = tpl.content.cloneNode(true);
      item.after(box);

      const editBox =item.nextElementSibling;
      // 현재 화면에 보이는 값들을 "대충" 파싱해서 폼에 채움
      // (가장 안전한 건 data-*로 저장해두는 건데, 일단 빠르게 구현)
      const titleText = item.querySelector('.fw-bold')?.childNodes?.[0]?.textContent?.trim() || '';
      const badgeText = item.querySelector('.badge')?.textContent?.trim() || '';

      // 디테일 텍스트에서 숫자 추출
      const detail = item.querySelector('.text-muted')?.textContent || '';
      const mMin  = detail.match(/(\d+)\s*분/);
      const mKcal = detail.match(/·\s*(\d+)\s*kcal/);
      const mSets = detail.match(/·\s*(\d+)\s*세트/);
      const mReps = detail.match(/×\s*(\d+)\s*회/);
      const mKm   = detail.match(/·\s*([\d.]+)\s*km/);

      // edit-box input 채우기
      editBox.querySelector('input[name="exercise_name"]').value = titleText;
      editBox.querySelector('input[name="duration_min"]').value = mMin ? mMin[1] : '';
      editBox.querySelector('input[name="burned_kcal"]').value  = mKcal ? mKcal[1] : '';
      editBox.querySelector('input[name="sets"]').value         = mSets ? mSets[1] : '';
      editBox.querySelector('input[name="reps"]').value         = mReps ? mReps[1] : '';
      editBox.querySelector('input[name="distance_km"]').value  = mKm ? mKm[1] : '';
      editBox.querySelector('input[name="memo"]').value         = ''; // 화면에 안보이니 비워둠

      // 운동 종류 셀렉트는 “현재 배지 글자”로 일치하는 옵션을 찾아 선택
      const sel = editBox.querySelector('select[name="exercise_id"]');
      [...sel.options].forEach(op => {
        if (op.textContent.trim() === badgeText) sel.value = op.value;
      });

      // 날짜는 dayCard data-date로 채움
      const dayCard = item.closest('.workout-day');
      const date = dayCard?.dataset?.date;
      if (date) editBox.querySelector('input[name="date"]').value = date;

      // 취소
      editBox.querySelector('.btn-cancel').addEventListener('click', () => {
        editBox.remove();
      });

      // 저장
      editBox.querySelector('.btn-save').addEventListener('click', async () => {
        const fd = new FormData();
        fd.append('date', editBox.querySelector('input[name="date"]').value);
        fd.append('exercise_id', editBox.querySelector('select[name="exercise_id"]').value);
        fd.append('exercise_name', editBox.querySelector('input[name="exercise_name"]').value);
        fd.append('duration_min', editBox.querySelector('input[name="duration_min"]').value);
        fd.append('burned_kcal', editBox.querySelector('input[name="burned_kcal"]').value);
        fd.append('sets', editBox.querySelector('input[name="sets"]').value);
        fd.append('reps', editBox.querySelector('input[name="reps"]').value);
        fd.append('distance_km', editBox.querySelector('input[name="distance_km"]').value);
        fd.append('memo', editBox.querySelector('input[name="memo"]').value);
        fd.append('_method', 'PUT'); // Laravel PUT

        const res = await fetch(`{{ url('/workouts') }}/${id}`, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}",
            'Accept': 'application/json'
          },
          body: fd
        });

        if (!res.ok) {
          alert('수정 실패');
          return;
        }

        const saved = await res.json();

const oldDayCard = item.closest('.workout-day');
const oldDate = oldDayCard?.dataset?.date;
const newDate = editBox.querySelector('input[name="date"]').value; // 사용자가 바꾼 날짜

// ✅ 날짜가 바뀐 경우: 새 날짜 카드로 DOM 이동
if (newDate && oldDate && newDate !== oldDate) {

  // 1) 새 날짜 카드가 없으면 생성
  let newDayCard = document.querySelector(`.workout-day[data-date="${newDate}"]`);
  if (!newDayCard) {
    newDayCard = document.createElement('div');
    newDayCard.className = 'card mb-4 workout-day';
    newDayCard.dataset.date = newDate;
    newDayCard.innerHTML = `
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div>
            <div class="fw-bold">${newDate}</div>
            <div class="text-muted small day-sum">총 0분 · 0 kcal</div>
          </div>
          <span class="badge bg-light text-dark day-count">0개 운동</span>
        </div>
        <div class="d-flex flex-column gap-3 workout-list"></div>
      </div>
    `;
    groupContainer.prepend(newDayCard);
  }

  // 2) 아이템 이동 (편집박스까지 같이 제거/정리)
  editBox.remove();             // 편집 UI 닫기
  newDayCard.querySelector('.workout-list').prepend(item);

  // 3) 헤더 재계산 (이전 날짜 / 새 날짜 둘 다)
  recalcDayHeader(oldDayCard);
  recalcDayHeader(newDayCard);

  // 4) 이전 날짜 카드에 운동 0개면 카드 삭제
  if (oldDayCard.querySelectorAll('.workout-item').length === 0) oldDayCard.remove();

  return; // ✅ 여기서 종료(아래에서 또 editBox.remove() 하지 않게)
}


        // ✅ 화면 텍스트 업데이트(수정 반영)
        const exTypeText = editBox.querySelector('select[name="exercise_id"] option:checked').textContent;
        const exName = saved.exercise_name;

        item.querySelector('.fw-bold').innerHTML = `
          ${exName}
          <span class="badge bg-light text-dark ms-2">${exTypeText}</span>
        `;

        item.querySelector('.text-muted').innerHTML = `
          ${saved.duration_min ?? 0}분 · ${saved.burned_kcal ?? 0} kcal
          ${saved.sets ? ` · ${saved.sets}세트` : ''}
          ${saved.reps ? ` × ${saved.reps}회` : ''}
          ${saved.distance_km ? ` · ${saved.distance_km} km` : ''}
        `;

        // ✅ 헤더 다시 계산(수정으로 값이 바뀌었을 수 있음)
        recalcDayHeader(dayCard);

        // 편집 닫기
        editBox.remove();
      });

      return;
    }
  });

  // ✅ 날짜 카드 헤더(총분/총kcal/개수) 다시 계산하는 함수
  function recalcDayHeader(dayCard) {
    if (!dayCard) return;
    const items = dayCard.querySelectorAll('.workout-item');

    let sumMin = 0;
    let sumKcal = 0;

    items.forEach(it => {
      const text = it.querySelector('.text-muted')?.textContent || '';
      const mMin  = text.match(/(\d+)\s*분/);
      const mKcal = text.match(/·\s*(\d+)\s*kcal/);

      sumMin  += mMin  ? parseInt(mMin[1], 10) : 0;
      sumKcal += mKcal ? parseInt(mKcal[1], 10) : 0;
    });

    // 너의 헤더 구조에 맞게 selector 조정:
    // 지금은 "총 ~~분 · ~~ kcal" 텍스트를 가진 엘리먼트가 dayCard 안에 있음
    const sumLine = [...dayCard.querySelectorAll('.text-muted.small')].find(el => el.textContent.includes('총'));
    if (sumLine) sumLine.textContent = `총 ${sumMin}분 · ${sumKcal} kcal`;

    const badge = dayCard.querySelector('.badge');
    if (badge) badge.textContent = `${items.length}개 운동`;
  }
</script>
<script>
  // ✅ 운동종류(셀렉트) → 보여줄 필드 정의 (운동 "이름" 기준)
  const rulesByTypeName = {
    '웨이트':        ['burned_kcal','sets','reps','weight_kg'],   // 거리 숨김
    '유산소':        ['burned_kcal','distance_km'],               // 세트/반복/무게 숨김
    '스트레칭':      [],                                          // 시간/메모만 (칼로리도 숨김)
    '코어':          ['burned_kcal','sets','reps'],                // 무게/거리 숨김 (무게 넣고싶으면 weight_kg 추가)
    '요가/필라테스': ['burned_kcal']                               // 칼로리만 옵션
  };

  function setFieldVisible(field, visible) {
    const wrap = document.querySelector(`[data-field="${field}"]`);
    if (!wrap) return;
    wrap.style.display = visible ? '' : 'none';

    // ✅ 숨길 때 값도 비워서 서버에 의미없는 값 안 들어가게
    if (!visible) {
      const input = wrap.querySelector('input, select, textarea');
      if (input) input.value = '';
    }
  }

  function applyWorkoutFieldRule() {
    const sel = document.querySelector('#workoutForm select[name="exercise_id"]');
    if (!sel) return;

    // 선택된 옵션의 텍스트(= exercises.name) 가져오기
    const typeName = sel.options[sel.selectedIndex]?.textContent?.trim() || '';
    const showFields = rulesByTypeName[typeName] ?? ['burned_kcal','sets','reps','weight_kg','distance_km']; // 정의 없으면 전부 보이기

    const allFields = ['burned_kcal','sets','reps','weight_kg','distance_km'];
    allFields.forEach(f => setFieldVisible(f, showFields.includes(f)));
  }

  // ✅ 이벤트 바인딩
  document.addEventListener('DOMContentLoaded', () => {
    const sel = document.querySelector('#workoutForm select[name="exercise_id"]');
    if (!sel) return;

    sel.addEventListener('change', applyWorkoutFieldRule);

    // 첫 로딩에도 한 번 적용
    applyWorkoutFieldRule();
  });
</script>

@endpush
