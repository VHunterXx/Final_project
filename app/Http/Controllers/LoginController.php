<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\users;            
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Route;

class LoginController extends Controller
{
    public function check(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|string',
            'password'   => 'required|string',
        ]);

        // $phone = $this->normalizePhone($data['phone']);
        $phone = trim($data['phone']);

        $phone = preg_replace('/\D/', '', $phone);


        $user = users::where(function ($q) use ($phone) {
                    $q->where('contact_number', $phone)
                      ->orWhere('secondary_number', $phone);
                })->first();

        if (!$user) {
            return back()->withErrors(['phone' => 'Invalid contact number or OTP'])->withInput();
        }

        // determine role_id (cast to int for reliable comparisons)
        $roleId = isset($user->role_id) ? (int) $user->role_id : null;

        // Store logged user info in session (minimal safe subset)
        Session::put('logged_user', [
            'id' => $user->id,
            'name' => ($user->first_name ?? '') . ' ' . ($user->last_name  ?? ''),
            'contact_number' => $user->contact_number,
            'secondary_number' => $user->secondary_number,
            'role_id' => $user->role_id,
        ]);

        // Decide redirect based on role_id
        if ($roleId === 1) {
            $routeName = 'discussion_resident';
        } elseif (in_array($roleId, [2,4,], true)) {
            $routeName = 'discussion_employee';
        } elseif ($roleId === 3) {
            $routeName = 'dashboard_approver';
        } elseif (in_array($roleId, [5,7], true)) {
            $routeName = 'dashboard_moderator';
        } elseif ($roleId === 6) {
            $routeName = 'dashboard_admin';
        } else {
            return redirect()->route('login')->with('error', 'Unknown role, redirected to login.');
        }

        // Ensure route exists before redirecting
        if (Route::has($routeName)) {
            return redirect()->route($routeName);
        }

        // fallback to a safe URL if the named route isn't defined
        return redirect()->route('login')->with('error', 'Unknown role, redirected to home.');

        
    }

    
}
