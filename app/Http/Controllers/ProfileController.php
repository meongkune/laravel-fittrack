<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        if (!session()->has('aid')) return redirect('/login');

        $user = Account::findOrFail(session('aid'));

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    public function update(Request $request)
    {
        if (!session()->has('aid')) return redirect('/login');

        $user = Account::findOrFail(session('aid'));

        $data = $request->validate([
  'name' => 'required|string|max:50',
  'email' => 'required|email|max:100',
  'phone' => 'nullable|string|max:30',
  'gender' => 'nullable|in:남,여',
  'height' => 'nullable|integer|min:50|max:250',
  'weight' => 'nullable|integer|min:20|max:300',
  'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
]);

        // 사진 업로드
        if ($request->hasFile('photo')) {
            // 기존 파일 삭제(선택)
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            $path = $request->file('photo')->store('profiles', 'public'); // storage/app/public/profiles/...
            $user->profile_photo_path = $path;
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'] ?? null;
        $user->gender = $data['gender'] ?? null;
        $user->height = $data['height'] ?? null;
        $user->weight = $data['weight'] ?? null;

        $user->save();

        return redirect()->route('profile.edit')->with('ok', '저장 완료!');
    }
}
