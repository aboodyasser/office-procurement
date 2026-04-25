<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GenderController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'gender' => 'required|in:male,female',
        ]);

        Auth::user()->update([
            'gender' => $request->gender,
        ]);

        return back()->with('success', 'تم تحديث الثيم بنجاح!');
    }
}
