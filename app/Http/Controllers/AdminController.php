<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\Exercise; // 네 모델명에 맞게(없으면 App\Models\ExerciseCategory 아님 "exercises"용)

class AdminController extends Controller
{
    private function adminGuard()
    {
        if (!session()->has('aid')) return redirect('/login');
        if ((int)session('rank') !== 1) abort(403);
        return null;
    }

    // 회원 목록
    public function users()
    {
        if ($r = $this->adminGuard()) return $r;

        $users = Account::orderByDesc('id')->get();
        return view('admin.users', compact('users'));
    }

    // 운동 종류 목록/추가/삭제
    public function exercises()
    {
        if ($r = $this->adminGuard()) return $r;

        $exercises = Exercise::orderBy('id')->get();
        return view('admin.exercises', compact('exercises'));
    }

    public function exercisesStore(Request $request)
    {
        if ($r = $this->adminGuard()) return $r;

        $data = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Exercise::create([
            'name' => $data['name'],
        ]);

        return redirect()->route('admin.exercises');
    }

    public function exercisesDelete($id)
    {
        if ($r = $this->adminGuard()) return $r;

        Exercise::where('id', $id)->delete();
        return redirect()->route('admin.exercises');
    }
}
