@extends('layout')
@section('title','회원 관리')
@section('content')
<h3 class="mb-3">회원 관리</h3>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th><th>이름</th><th>아이디</th><th>이메일</th><th>rank</th>
    </tr>
  </thead>
  <tbody>
    @foreach($users as $u)
    <tr>
      <td>{{ $u->id }}</td>
      <td>{{ $u->name }}</td>
      <td>{{ $u->uid }}</td>
      <td>{{ $u->email }}</td>
      <td>
  {{ (int)$u->rank === 1 ? '관리자' : '사용자' }}
</td>

    </tr>
    @endforeach
  </tbody>
</table>
@endsection