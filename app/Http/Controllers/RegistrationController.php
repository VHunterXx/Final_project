<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resident;
use App\Models\users;

class RegistrationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lName' => 'required|string|max:255',
            'fName' => 'required|string|max:255',
            'mName' => 'nullable|string|max:255',
            'suffix' => 'nullable|string|max:10',
            'dob' => 'required|date',
            'sex' => 'required|string',
            'civil-status' => 'required|string',
            'role' => 'required|string',
            'primary_contact' => 'required|string|max:10',
            'secondary_contact' => 'nullable|string|max:10',
            'otp' => 'nullable|string|max:10',
            'home-add' => 'nullable|string|max:255',
            'barangay' => 'required|string',
            'phase' => 'nullable|string',
            'package' => 'nullable|string',
        ]);

        users::create([
            'last_name' => $validated['lName'],
            'first_name' => $validated['fName'],
            'middle_name' => $validated['mName'] ?? null,
            'suffix' => $validated['suffix'] ?? null,
            'dob' => $validated['dob'],
            'sex' => $validated['sex'],
            'civil_status' => $validated['civil-status'],
            'role' => $validated['role'],
            'primary_contact' => $validated['primary_contact'],
            'secondary_contact' => $validated['secondary_contact'] ?? null,
            'otp' => $validated['otp'] ?? null,
            'home_address' => $validated['home-add'] ?? null,
            'barangay' => $validated['barangay'],
            'phase' => $validated['phase'] ?? null,
            'package' => $validated['package'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Registration successful.');
    }
}
