<?php

namespace App\Services;

use App\Models\SocietyUsers;
class AuthenticateService
{

    public function __construct(
        private \App\Services\Validate\AuthenticateValidate $validateService
    ) {}

    function authenticateUser(array $data)
    {
        if (!$this->validateService->validateAuthenticate($data)) {
            return response()->json(['message' => 'ID Card Number or Password incorrect'], 401);
        }

        // check in db
        $user = SocietyUsers::where('ID_card_number', $data['ID_card_number'])
            ->where('password', $data['password'])
            ->first();

        if (!$user) {
            throw new \InvalidArgumentException("Invalid id card number or password");
            //return 401
            return response()->json(['message' => 'ID Card Number or Password Incorrect'], 401);
            }
        $token = $user->createToken('auth-token')->plainTextToken;
        $parts = explode('|', $token, 2);
        $plainPart = $parts[1] ?? $token;
        $hashed = hash('sha256', $plainPart);

        return response()->json([
            'name' => $user->name,
            'born_date' => $user->born_date,
            'email' => $user->email,
            'token' => $token,
            'hashed_token' => $hashed,
            'regional' => [
                'id' => $user->regional_id,
                'province' => $user->regional_province,
                'district' => $user->regional_district
            ]
        ], 200);
    }
}
