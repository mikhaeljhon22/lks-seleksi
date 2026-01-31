<?php

namespace App\Services;

use App\Models\PersonalAccessTokens;
use App\Models\validations;
use App\Services\RequestDataValidation\Validate\ValidationRequest;

use function PHPUnit\Framework\isFalse;

class RequestValidation
{
    public function __construct(private ValidationRequest $validationRequest) {}

    function validateRequest(array $data)
    {
        //call validation
        $validate = $this->validationRequest->validateValidationRequest($data);

        if (isFalse($validate)) {
            $header = request()->header('Authorization');
            $token = str_replace('Bearer ', '', $header);

            $parts = explode('|', $token, 2);
            $plainPart = $parts[1] ?? null;
            $hashed = hash('sha256', $plainPart);

            $tokenID = PersonalAccessTokens::where('token', $hashed)->first();
            $addValidation = validations::create([
                'society_id' => $tokenID->tokenable_id,
                'job' => $data['job'],
                'job_description' => $data['job_description'],
                'income' => $data['income'],
                'reason_accepted' => $data['reason_accepted']
            ]);
            return $addValidation ? response()->json(['message' => 'Request data validation sent successful'], 200) : false;
        }
        return true;
    }

    function getValidation(array $data)
    {
        //get query limit
        $limit = $data['limit'] ?? 5; //for example is 5
        $offset = $data['offset'] ?? 0;
        $header = request()->header('Authorization');
        $token = str_replace('Bearer ', '', $header);

        $parts = explode('|', $token, 2);
        $plainPart = $parts[1] ?? null;
        $hashed = hash('sha256', $plainPart);

        $tokenID = PersonalAccessTokens::where('token', $hashed)->first();
        $tokenableID = $tokenID->tokenable_id;

        $getValidaation = validations::where('society_id', $tokenableID)
            ->limit($limit)
            ->offset($offset)
            ->first();

        if ($getValidaation) {
            return response()->json(['validation' => [
                "id" => $getValidaation->id,
                "job" => $getValidaation->job,
                "job_description" => $getValidaation->job_description,
                "income" => $getValidaation->income,
                "reason_accepted" => $getValidaation->reason_accepted,
                "validator_notes" => $getValidaation->validator_notes ?? null,
                "validator_name" => null
            ]], 200);
        }
    }
}

//BobbSarr