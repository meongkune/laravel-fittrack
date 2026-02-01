@extends('layout')
@section('title','운동 종류 관리')
@section('content')
<h3 class="mb-3">운동 종류 관리</h3>

<form method="POST" action="{{ route('admin.exercises.store') }}" class="d-flex gap-2 mb-3">
  @csrf
  <input type="text" name="name" class="form-control" placeholder="새 운동 종류(예: 스트레칭)" required>
  <button class="btn btn-dark">추가</button>
</form>

<table class="table table-bordered">
  <thead>
    <tr><th>ID</th><th>이름</th><th>삭제</th></tr>
  </thead>
  <tbody>
    @foreach($exercises as $ex)
    <tr>
      <td>{{ $ex->id }}</td>
      <td>{{ $ex->name }}</td>
      <td>
        <form method="POST" action="{{ route('admin.exercises.delete',$ex->id) }}">
          @csrf
          @method('DELETE')
          <button class="btn btn-sm btn-danger" onclick="return confirm('삭제할까요?')">삭제</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection