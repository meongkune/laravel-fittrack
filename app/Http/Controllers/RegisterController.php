<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;


class RegisterController extends Controller
{
    public function form()
    {
        return view('register.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'uid' => 'required|string|max:50|unique:accounts,uid',
            'pwd' => 'required|string|min:4|confirmed', // pwd_confirmation 필요
            'name' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
        ]);

        Account::create([
            'uid' => $data['uid'],
            'pwd' => $data['pwd'],   // 평문 저장
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'rank' => 0,
            // gender/height/weight는 지금 입력 안 받으니까 자동 null OK
        ]);

        return redirect()->route('login.form')->with('msg', '회원가입 완료! 로그인 해주세요.');
    }
}
