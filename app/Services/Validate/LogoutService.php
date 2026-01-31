<?php

namespace App\Services\Validate;

use App\Models\PersonalAccessTokens;

class LogoutService
{
    function logoutUser($user)
    {
        $header = request()->header('Authorization');
        $token = str_replace('Bearer ', '', $header);

        $parts = explode('|', $token, 2);
        $plainPart = $parts[1] ?? null;
        $hashed = hash('sha256', $plainPart);

        $deleted = PersonalAccessTokens::where('token', $hashed)->delete();
        if ($deleted) {
            return response()->json(['message' => 'Logout success'], 200);
        } else {
            return response()->json(['message' => 'Logout failed'], 400);
        }
    }
}
