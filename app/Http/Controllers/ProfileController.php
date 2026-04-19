<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return view('customer.profile.edit', [
            'user' => $user
        ]);
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'unique:users,phone,' . $user->id], // التأكد من عدم تكرار الرقم
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        return redirect()->back()->with('success', 'Vos informations personnelles ont été mises à jour avec succès');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'], // التحقق من كلمة المرور الحالية
            'password' => ['required', 'confirmed', Password::defaults()], // كلمة مرور جديدة قوية ومؤكدة
        ]);
        
        /** @var \App\Models\User $user */
          $user = Auth::user();   
            $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Le mot de passe a été modifié avec succès');
    }
}
