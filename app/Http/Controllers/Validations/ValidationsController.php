<?php

namespace App\Http\Controllers\Validations;

use App\Http\Controllers\Controller;
use App\Services\RequestValidation;
use Illuminate\Http\Request;


class ValidationsController extends Controller
{
    public function __construct(
        private RequestValidation $validationRequestService
    ) {}

    function validateRequest(Request $request)
    {
        $data = $request->only([
            'society_id',
            'job',
            'job_description',
            'income',
            'reason_accepted'
        ]);
        return $this->validationRequestService->validateRequest($data);
    }

    function getValidations(Request $request) {
        $data = $request->only([
            'limit',
            'offset'
        ]);
        return $this->validationRequestService->getValidation($data);
    }
}
