<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user?->hasRole('hrm_officer')) {
            return redirect()->route('admin.hrm.index');
        }

        if ($user?->hasRole('operations_officer_clerk')) {
            return redirect()->route('operations.index');
        }

        return $request->wantsJson()
            ? response()->json(['two_factor' => false])
            : redirect()->intended(config('fortify.home'));
    }
}
