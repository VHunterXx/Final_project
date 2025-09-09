<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Illuminate\Support\Facades\Auth;

class HandleInertiaRequests extends Middleware
{
    // public function share(Request $request): array
    // {
    //     return array_merge(parent::share($request), [
    //         'auth' => [
    //             'user' => function () use ($request) {
    //                 // Prefer real authenticated user if present
    //                 $u = $request->user();
    //                 if ($u) {
    //                     return [
    //                         'id' => $u->id,
    //                         'name' => $u->first_name . ' ' . $u->last_name,
    //                         'contact_contact' => $u->contact_number,
    //                         'secondary_number' => $u->secondary_number,
    //                         'role_id' => $u->role_id ?? null,
    //                     ];
    //                 }
                    

    //                 // Fallback to session-based logged_user
    //                 $sessionUser = $request->session()->get('logged_user');
    //                 if ($sessionUser) {
    //                     return [
    //                         'id' => $sessionUser['id'] ?? null,
    //                         'name' => $sessionUser['name'] ?? null,
    //                         'primary_contact' => $sessionUser['pri_num'] ?? null,
    //                         'secondary_contact' => $sessionUser['sec_num'] ?? null,
    //                         'role_id' => $sessionUser['role_id'] ?? null,
    //                     ];
    //                 }

    //                 return null;
    //             },
    //         ],
    //         'flash' => [
    //             'success' => fn () => $request->session()->get('success'),
    //             'error'   => fn () => $request->session()->get('error'),
    //         ],
    //     ]);
    // }

    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'auth' => [
                'user' => fn () => $this->resolveUser($request),
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
        ]);
    }

    protected function resolveUser(Request $request)
    {
        // Prefer the authenticated user (if you call Auth::login())
        $u = $request->user();
        if ($u) {
            return [
                'id' => $u->id,
                'name' => (($u->first_name ?? '') . ' ' . ($u->last_name ?? '')),
                'primary_contact' => $u->contact_number ?? null,
                'secondary_contact' => $u->secondary_number ?? null,
                'role_id' => $u->role_id ?? null,
            ];
        }

        // Fallback to session-stored 'logged_user'
        $sessionUser = $request->session()->get('logged_user');
        if ($sessionUser) {
            return [
                'id' => $sessionUser['id'] ?? null,
                'name' => $sessionUser['name'] ?? null,
                'primary_contact' => $sessionUser['contact_number'] ?? null,
                'secondary_contact' => $sessionUser['secondary_number'] ?? null,
                'role_id' => $sessionUser['role_id'] ?? null,
            ];
        }

        return null;
    }
}
