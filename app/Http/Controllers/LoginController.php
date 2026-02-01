<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Account;


class LoginController extends Controller
{
    /* 로그인 화면 */
    public function form()
    {
        return view('login.form');
    }

    /* 로그인 체크 */
    public function check(Request $request)
    {
        $request->validate([
            'uid' => 'required',
            'pwd' => 'required',
        ]);

        $account = Account::where('uid', $request->uid)
                  ->where('pwd', $request->pwd)
                  ->first();
        
        if (!$account) {
            return back()->with('error', '아이디 또는 비밀번호가 틀렸습니다.');
        }


        /* 세션 저장 (sale1 방식) */
        session([
            'aid'   => $account->id,
            'uid'   => $account->uid,
            'name'  => $account->name,
            'rank'  => $account->rank,
        ]);

        return redirect('/dashboard');
    }

    /* 로그아웃 */
    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}
