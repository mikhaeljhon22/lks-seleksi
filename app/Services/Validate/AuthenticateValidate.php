<?php

namespace App\Services\Validate;

class AuthenticateValidate
{

    //create rule for authenticate 
    private $rule = [
        'ID_card_number' => 'required|numeric|digits:8',
        'password' => 'required|numeric|digits:6'
    ];

    function validateAuthenticate(array $data): bool
    {

        $validate = validator($data, $this->rule);
        if ($validate->fails()) {
            return false;
        }
        return true;
    }
}
