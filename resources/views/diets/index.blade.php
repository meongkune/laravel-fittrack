@extends('layout')
@section('title','식단 관리')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
  <div>
    <h3 class="mb-1">식단 관리 🍎</h3>
    <p class="text-muted mb-0">오늘의 식단을 기록하고 영양소를 관리하세요</p>
  </div>
  <button id="btnToggleForm" class="btn btn-primary">+ 식사 추가</button>
</div>

{{-- ✅ 상단 요약 박스(오늘) --}}
@php
  $k = $todaySum['kcal']; $kp = min(100, ($goals['kcal']>0? ($k/$goals['kcal']*100):0));
  $p = $todaySum['protein']; $pp = min(100, ($goals['protein']>0? ($p/$goals['protein']*100):0));
  $c = $todaySum['carbs']; $cp = min(100, ($goals['carbs']>0? ($c/$goals['carbs']*100):0));
  $f = $todaySum['fat']; $fp = min(100, ($goals['fat']>0? ($f/$goals['fat']*100):0));
@endphp

<div class="card mb-3">
  <div class="card-body">
    <div class="fw-bold mb-1">오늘의 영양 섭취 현황</div>
    <div class="text-muted small mb-3">{{ \Carbon\Carbon::parse($today)->format('n월 j일 (D)') }}</div>

    <div class="row g-3">
      <div class="col-md-3">
        <div class="d-flex justify-content-between small">
          <span>칼로리</span><span><span id="sumKcal">{{ $k }}</span> / {{ $goals['kcal'] }} kcal</span>
        </div>
        <div class="progress" style="height:6px;"><div id="barKcal" class="progress-bar" style="width:{{ $kp }}%"></div></div>
        <div class="text-muted small mt-1"><span id="remainKcal">{{ max(0,$goals['kcal']-$k) }}</span> kcal 남음</div>
      </div>

      <div class="col-md-3">
        <div class="d-flex justify-content-between small">
          <span>단백질</span><span><span id="sumProtein">{{ $p }}</span> / {{ $goals['protein'] }}g</span>
        </div>
        <div class="progress" style="height:6px;"><div id="barProtein" class="progress-bar" style="width:{{ $pp }}%"></div></div>
        <div class="text-muted small mt-1"><span id="remainProtein">{{ max(0,$goals['protein']-$p) }}</span>g 남음</div>
      </div>

      <div class="col-md-3">
        <div class="d-flex justify-content-between small">
          <span>탄수화물</span><span><span id="sumCarbs">{{ $c }}</span> / {{ $goals['carbs'] }}g</span>
        </div>
        <div class="progress" style="height:6px;"><div id="barCarbs" class="progress-bar" style="width:{{ $cp }}%"></div></div>
        <div class="text-muted small mt-1"><span id="remainCarbs">{{ max(0,$goals['carbs']-$c) }}</span>g 남음</div>
      </div>

      <div class="col-md-3">
        <div class="d-flex justify-content-between small">
          <span>지방</span><span><span id="sumFat">{{ $f }}</span> / {{ $goals['fat'] }}g</span>
        </div>
        <div class="progress" style="height:6px;"><div id="barFat" class="progress-bar" style="width:{{ $fp }}%"></div></div>
        <div class="text-muted small mt-1"><span id="remainFat">{{ max(0,$goals['fat']-$f) }}</span>g 남음</div>
      </div>
    </div>
  </div>
</div>

{{-- ✅ 추가 폼 --}}
<div id="createBox" class="card mb-3" style="display:none;">
  <div class="card-body">
    <h6 class="mb-2">새 식사 기록 추가</h6>
    <p class="text-muted mb-3">식사 정보와 영양소를 입력하세요</p>

    <form id="dietForm">
      @csrf
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">식사 날짜</label>
          <input type="date" name="date" class="form-control" value="{{ $today }}">
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label">식사 시간</label>
          <select name="meal_type" class="form-control" required>
            <option value="아침">아침</option>
            <option value="점심">점심</option>
            <option value="저녁">저녁</option>
            <option value="간식">간식</option>
          </select>
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label">음식 이름</label>
          <input type="text" name="food" class="form-control" placeholder="예: 닭가슴살 샐러드" required>
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label">칼로리 (kcal)</label>
          <input type="number" name="intake_kcal" class="form-control" value="450" min="0" required>
        </div>

        <div class="col-md-4 mb-3">
          <label class="form-label">단백질 (g)</label>
          <input type="number" name="protein_g" class="form-control" value="45" min="0">
        </div>

        <div class="col-md-4 mb-3">
          <label class="form-label">탄수화물 (g)</label>
          <input type="number" name="carbs_g" class="form-control" value="32" min="0">
        </div>

        <div class="col-md-4 mb-3">
          <label class="form-label">지방 (g)</label>
          <input type="number" name="fat_g" class="form-control" value="15" min="0">
        </div>

        <div class="col-12 mb-3">
          <label class="form-label">메모</label>
          <input type="text" name="memo" class="form-control">
        </div>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-primary flex-grow-1" type="submit">저장하기</button>
        <button class="btn btn-light" type="button" id="btnCancel">취소</button>
      </div>
    </form>
  </div>
</div>

{{-- ✅ 탭 --}}
<div class="card mb-3">
  <div class="card-body py-2">
    <div class="d-flex justify-content-between text-center">
      @php
        $tabs = ['all'=>'전체','아침'=>'아침','점심'=>'점심','저녁'=>'저녁','간식'=>'간식'];
      @endphp
      @foreach($tabs as $key=>$label)
        <a class="flex-fill py-2 text-decoration-none {{ $meal===$key ? 'fw-bold' : 'text-muted' }}"
           href="{{ route('meals.index', $key==='all' ? [] : ['meal'=>$key]) }}">
          {{ $label }}
        </a>
      @endforeach
    </div>
  </div>
</div>

{{-- ✅ 날짜별 리스트 --}}
<div id="groupContainer">
@foreach($grouped as $date => $rows)
  @php
    $sumKcalDay = (int)$rows->sum('intake_kcal');
    $sumPDay = (int)$rows->sum('protein_g');
    $sumCDay = (int)$rows->sum('carbs_g');
    $sumFDay = (int)$rows->sum('fat_g');
  @endphp

  <div class="card mb-4 meal-day" data-date="{{ $date }}">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
          <div class="fw-bold">{{ \Carbon\Carbon::parse($date)->format('n월 j일 (D)') }}</div>
          <div class="text-muted small day-sum">
            {{ $sumKcalDay }} kcal · 단백질 {{ $sumPDay }}g · 탄수화물 {{ $sumCDay }}g · 지방 {{ $sumFDay }}g
          </div>
        </div>
        <span class="badge bg-light text-dark day-count">{{ $rows->count() }}개 식사</span>
      </div>

      <div class="d-flex flex-column gap-3 meal-list">
        @foreach($rows as $d)
          <div class="border rounded p-3 d-flex justify-content-between align-items-center meal-item" data-id="{{ $d->id }}">
            <div>
              <div class="fw-bold">
                {{ $d->food }}
                <span class="badge bg-light text-dark ms-2">{{ $d->meal_type }}</span>
              </div>
              <div class="text-muted small">
                {{ $d->intake_kcal }} kcal · 단백질  {{ $d->protein_g ?? 0 }}g · 탄수화물  {{ $d->carbs_g ?? 0 }}g · 지방  {{ $d->fat_g ?? 0 }}g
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

<template id="dietEditTpl">
  <div class="edit-box bg-light border rounded p-3 mt-3">
    <div class="row g-2">
      <div class="col-md-3">
        <label class="form-label small mb-1">식사</label>
        <select name="meal_type" class="form-control form-control-sm">
          <option value="아침">아침</option>
          <option value="점심">점심</option>
          <option value="저녁">저녁</option>
          <option value="간식">간식</option>
        </select>
      </div>

      <div class="col-md-5">
        <label class="form-label small mb-1">음식명</label>
        <input type="text" name="food" class="form-control form-control-sm">
      </div>

      <div class="col-md-4">
        <label class="form-label small mb-1">날짜</label>
        <input type="date" name="date" class="form-control form-control-sm">
      </div>

      <div class="col-md-3">
        <label class="form-label small mb-1">kcal</label>
        <input type="number" name="intake_kcal" class="form-control form-control-sm">
      </div>
      <div class="col-md-3">
        <label class="form-label small mb-1">단백질(g)</label>
        <input type="number" name="protein_g" class="form-control form-control-sm">
      </div>
      <div class="col-md-3">
        <label class="form-label small mb-1">탄수(g)</label>
        <input type="number" name="carbs_g" class="form-control form-control-sm">
      </div>
      <div class="col-md-3">
        <label class="form-label small mb-1">지방(g)</label>
        <input type="number" name="fat_g" class="form-control form-control-sm">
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
  const form = document.getElementById('dietForm');
  const groupContainer = document.getElementById('groupContainer');

  const goals = {
    kcal: {{ (int)$goals['kcal'] }},
    protein: {{ (int)$goals['protein'] }},
    carbs: {{ (int)$goals['carbs'] }},
    fat: {{ (int)$goals['fat'] }},
  };

  function setBar(barId, val, goal){
    const pct = goal > 0 ? Math.min(100, (val/goal)*100) : 0;
    document.getElementById(barId).style.width = pct + '%';
  }

  toggleBtn.addEventListener('click', () => {
    createBox.style.display = (createBox.style.display === 'none') ? 'block' : 'none';
  });
  cancelBtn.addEventListener('click', () => createBox.style.display = 'none');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const fd = new FormData(form);

    const res = await fetch("{{ route('meals.store') }}", {
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": "{{ csrf_token() }}",
        "Accept": "application/json"
      },
      body: fd
    });

    if (!res.ok) { alert("저장 실패"); return; }

    const saved = await res.json();

    // 화면 표시에 필요한 텍스트들(입력값 그대로 쓰면 됨)
    const food = form.querySelector('input[name="food"]').value;
    const mealTypeText = form.querySelector('select[name="meal_type"] option:checked').textContent;

    const date = fd.get('date');

    // 날짜 카드 없으면 생성
    let dayCard = document.querySelector(`.meal-day[data-date="${date}"]`);
    if (!dayCard) {
      dayCard = document.createElement('div');
      dayCard.className = 'card mb-4 meal-day';
      dayCard.dataset.date = date;
      dayCard.innerHTML = `
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
              <div class="fw-bold">${date}</div>
              <div class="text-muted small day-sum">0 kcal · P 0g · C 0g · F 0g</div>
            </div>
            <span class="badge bg-light text-dark day-count">0개 식사</span>
          </div>
          <div class="d-flex flex-column gap-3 meal-list"></div>
        </div>
      `;
      groupContainer.prepend(dayCard);
    }

    const list = dayCard.querySelector('.meal-list');
    const item = document.createElement('div');
    item.className = 'border rounded p-3 d-flex justify-content-between align-items-center meal-item';
    item.dataset.id = saved.id;

    item.innerHTML = `
      <div>
        <div class="fw-bold">
          ${food}
          <span class="badge bg-light text-dark ms-2">${mealTypeText}</span>
        </div>
        <div class="text-muted small">
          ${(saved.intake_kcal ?? 0)} kcal · P ${(saved.protein_g ?? 0)}g · C ${(saved.carbs_g ?? 0)}g · F ${(saved.fat_g ?? 0)}g
        </div>
      </div>
<div class="d-flex gap-2">
  <button class="btn btn-sm btn-outline-secondary btn-edit" type="button">✎</button>
  <button class="btn btn-sm btn-outline-danger btn-del" type="button">🗑</button>
</div>

    `;
    list.prepend(item);

    // ✅ 날짜 카드 요약/개수 갱신
    const sumEl = dayCard.querySelector('.day-sum');
    const countEl = dayCard.querySelector('.day-count');

    const addK = parseInt(saved.intake_kcal ?? 0, 10) || 0;
    const addP = parseInt(saved.protein_g ?? 0, 10) || 0;
    const addC = parseInt(saved.carbs_g ?? 0, 10) || 0;
    const addF = parseInt(saved.fat_g ?? 0, 10) || 0;

    const prev = sumEl.textContent;
    const prevK = parseInt((prev.match(/(\d+)\s*kcal/)||[0,0])[1],10)||0;
    const prevP = parseInt((prev.match(/P\s*(\d+)g/)||[0,0])[1],10)||0;
    const prevC = parseInt((prev.match(/C\s*(\d+)g/)||[0,0])[1],10)||0;
    const prevF = parseInt((prev.match(/F\s*(\d+)g/)||[0,0])[1],10)||0;

    sumEl.textContent = `${prevK+addK} kcal · P ${prevP+addP}g · C ${prevC+addC}g · F ${prevF+addF}g`;

    const prevCount = parseInt((countEl.textContent.match(/(\d+)개/)||[0,0])[1],10)||0;
    countEl.textContent = `${prevCount+1}개 식사`;

    // ✅ 상단(오늘) 요약 박스도, 추가한 날짜가 "오늘"이면 갱신
    const today = "{{ $today }}";
    if (date === today) {
      const sumKcalEl = document.getElementById('sumKcal');
      const sumProteinEl = document.getElementById('sumProtein');
      const sumCarbsEl = document.getElementById('sumCarbs');
      const sumFatEl = document.getElementById('sumFat');

      const nk = (parseInt(sumKcalEl.textContent,10)||0) + addK;
      const np = (parseInt(sumProteinEl.textContent,10)||0) + addP;
      const nc = (parseInt(sumCarbsEl.textContent,10)||0) + addC;
      const nf = (parseInt(sumFatEl.textContent,10)||0) + addF;

      sumKcalEl.textContent = nk;
      sumProteinEl.textContent = np;
      sumCarbsEl.textContent = nc;
      sumFatEl.textContent = nf;

      document.getElementById('remainKcal').textContent = Math.max(0, goals.kcal - nk);
      document.getElementById('remainProtein').textContent = Math.max(0, goals.protein - np);
      document.getElementById('remainCarbs').textContent = Math.max(0, goals.carbs - nc);
      document.getElementById('remainFat').textContent = Math.max(0, goals.fat - nf);

      setBar('barKcal', nk, goals.kcal);
      setBar('barProtein', np, goals.protein);
      setBar('barCarbs', nc, goals.carbs);
      setBar('barFat', nf, goals.fat);
    }

    form.reset();
    createBox.style.display = 'none';
  });
</script>

<script>
  const dietContainer = document.getElementById('groupContainer'); // ✅ 실제 id
  const csrf = "{{ csrf_token() }}";

  if (dietContainer) {
    dietContainer.addEventListener('click', async (e) => {
      const item = e.target.closest('.meal-item'); // ✅ 실제 클래스
      if (!item) return;

      const id = item.dataset.id;

      // --------------------
      // 삭제
      // --------------------
      if (e.target.closest('.btn-del')) {
        if (!confirm('이 식단 기록을 삭제할까요?')) return;

       const res = await fetch(`{{ url('/diets') }}/${id}`, {
  method: 'DELETE',
  headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
});

        if (!res.ok) { alert('삭제 실패'); return; }

        const dayCard = item.closest('.meal-day'); // ✅ 실제 클래스
        item.remove();

        // ✅ day header 다시 계산
        recalcMealHeader(dayCard);

        if (dayCard && dayCard.querySelectorAll('.meal-item').length === 0) dayCard.remove();
        return;
      }

      // --------------------
      // 수정
      // --------------------
      if (e.target.closest('.btn-edit')) {
        // 이미 열려있으면 닫기
        const existing = item.querySelector('.edit-box');
        if (existing) { existing.remove(); return; }

        // 다른 edit-box 닫기
        document.querySelectorAll('.edit-box').forEach(x => x.remove());

        // 템플릿 붙이기 (meal-item 바로 아래에 붙이면 보기 좋음)
        const tpl = document.getElementById('dietEditTpl');
        item.after(tpl.content.cloneNode(true));

        const box = item.nextElementSibling; // 방금 붙인 edit-box

        // 현재 표시값 파싱
        const title = item.querySelector('.fw-bold')?.childNodes?.[0]?.textContent?.trim() || '';
        const badge = item.querySelector('.badge')?.textContent?.trim() || '';
        const detail = item.querySelector('.text-muted')?.textContent || '';

        const mKcal = detail.match(/(\d+)\s*kcal/);
        const mP = detail.match(/단백질\s*(\d+)g|P\s*(\d+)g/);
        const mC = detail.match(/탄수화물\s*(\d+)g|C\s*(\d+)g/);
        const mF = detail.match(/지방\s*(\d+)g|F\s*(\d+)g/);

        box.querySelector('input[name="food"]').value = title;
        box.querySelector('select[name="meal_type"]').value = badge || '아침';

        // 날짜는 상위 카드 data-date 사용
        const dayCard = item.closest('.meal-day');
        const oldDate = dayCard?.dataset?.date;
        if (oldDate) box.querySelector('input[name="date"]').value = oldDate;

        box.querySelector('input[name="intake_kcal"]').value = mKcal ? mKcal[1] : '';
        box.querySelector('input[name="protein_g"]').value   = mP ? (mP[1] || mP[2]) : '';
        box.querySelector('input[name="carbs_g"]').value     = mC ? (mC[1] || mC[2]) : '';
        box.querySelector('input[name="fat_g"]').value       = mF ? (mF[1] || mF[2]) : '';
        box.querySelector('input[name="memo"]').value        = '';

        // 취소
        box.querySelector('.btn-cancel').addEventListener('click', () => box.remove());

        // 저장
        box.querySelector('.btn-save').addEventListener('click', async () => {
          const newDate = box.querySelector('input[name="date"]').value;

          const fd = new FormData();
          fd.append('date', newDate);
          fd.append('meal_type', box.querySelector('select[name="meal_type"]').value);
          fd.append('food', box.querySelector('input[name="food"]').value);
          fd.append('intake_kcal', box.querySelector('input[name="intake_kcal"]').value);
          fd.append('protein_g', box.querySelector('input[name="protein_g"]').value);
          fd.append('carbs_g', box.querySelector('input[name="carbs_g"]').value);
          fd.append('fat_g', box.querySelector('input[name="fat_g"]').value);
          fd.append('memo', box.querySelector('input[name="memo"]').value);
          fd.append('_method', 'PUT');

          const res = await fetch(`{{ url('/diets') }}/${id}`, { // ✅ 네 라우트에 맞게
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: fd
          });

          if (!res.ok) { alert('수정 실패'); return; }

          const saved = await res.json();

          // ✅ 날짜가 바뀌면: 화면에서 "그 날짜 카드로 이동"까지 해줘야 안 꼬임
          // 지금은 간단하게: 날짜 바뀌면 새로고침 권장 or 아래 이동 로직 사용
          if (oldDate && newDate && oldDate !== newDate) {
            alert('날짜를 변경했어요. 화면 반영을 위해 새로고침해 주세요.');
          }

          // 화면 텍스트 업데이트
          item.querySelector('.fw-bold').innerHTML = `
            ${saved.food}
            <span class="badge bg-light text-dark ms-2">${saved.meal_type}</span>
          `;

          item.querySelector('.text-muted').innerHTML = `
            ${saved.intake_kcal ?? 0} kcal · 단백질 ${saved.protein_g ?? 0}g · 탄수화물 ${saved.carbs_g ?? 0}g · 지방 ${saved.fat_g ?? 0}g
          `;

          box.remove();
          recalcMealHeader(dayCard);
        });

        return;
      }
    });
  }

  // ✅ 날짜 카드 헤더(합계/개수) 다시 계산
  function recalcMealHeader(dayCard) {
    if (!dayCard) return;
    const items = dayCard.querySelectorAll('.meal-item');

    let sumK = 0, sumP = 0, sumC = 0, sumF = 0;

    items.forEach(it => {
      const text = it.querySelector('.text-muted')?.textContent || '';
      const k = parseInt((text.match(/(\d+)\s*kcal/)||[0,0])[1],10)||0;
      const p = parseInt((text.match(/단백질\s*(\d+)g/)||[0,0])[1],10)||0;
      const c = parseInt((text.match(/탄수화물\s*(\d+)g/)||[0,0])[1],10)||0;
      const f = parseInt((text.match(/지방\s*(\d+)g/)||[0,0])[1],10)||0;
      sumK += k; sumP += p; sumC += c; sumF += f;
    });

    const sumEl = dayCard.querySelector('.day-sum');
    if (sumEl) sumEl.textContent = `${sumK} kcal · 단백질 ${sumP}g · 탄수화물 ${sumC}g · 지방 ${sumF}g`;

    const countEl = dayCard.querySelector('.day-count');
    if (countEl) countEl.textContent = `${items.length}개 식사`;
  }
</script>

@endpush
