<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        /** @var \Illuminate\Database\Eloquent\Model $user */
        $user = Auth::user();
        $data = $request->all();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Intenzionalmente vulnerabile a Mass Assignment per dimostrare Challenge 6
        $user->update($data);

        return back()->with('status', 'Profilo aggiornato');
    }
}
