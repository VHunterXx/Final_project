<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\users;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:10',
            'password' => 'required|string|min:8|confirmed', // ✅ uses password_confirmation
        ]);

        $user = users::where('last_name', $request->last_name)
                    ->where('first_name', $request->first_name)
                    ->firstOrFail();

        $user->contact_number = $request->contact_number;
        $user->secondary_number = $request->secondary_contact; // ✅ matches migration column name
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('login')->with('success', 'Account updated successfully!');
    }
}
