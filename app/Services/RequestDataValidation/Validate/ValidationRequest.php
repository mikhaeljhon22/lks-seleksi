<?php

namespace App\Services\RequestDataValidation\Validate;

class ValidationRequest
{
    private $rule = [
        'job' => 'required|string|max:255',
        'job_description' => 'required|string|max:1000',
        'income' => 'required|numeric|min:0',
        'reason_accepted' => 'required|string|max:1000'
    ];

    function validateValidationRequest(array $data): bool
    {


        $validate = validator($data, $this->rule);
        if ($validate->fails()) {
            return false;
        }
        return true;
    }
}
