<?php

namespace App\Services\Installments\Validation;

class InstallmentsValidation
{
    private $rule = [
        'installment_id' => 'required|numeric',
        'month' => 'required|numeric|between:1,12',
        'notes' => 'string|nullable'
    ];


    function valiadateApplyInstallment(array $data): bool
    {
        $validate = validator($data, $this->rule);
        if ($validate->fails()) {
            return false;
        }
        return true;
    }
}
