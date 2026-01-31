<?php

namespace App\Services\Installments;


class InstallmentsService
{

    public function __construct(
        private \App\Services\Installments\Validation\InstallmentsValidation $installmentsValidation
    ) {}

    function applyInstallment(array $data)
    {
        $validate = $this->installmentsValidation->valiadateApplyInstallment($data);
        if (!$validate) {
            return response()->json(['message' => 'validation failed'], 422);
        }

        //find the cars

    }
}
