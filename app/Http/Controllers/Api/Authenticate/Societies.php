<?php

namespace App\Http\Controllers\Api\Authenticate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Societies extends Controller
{
    public function __construct(
        private \App\Services\AuthenticateService $authenticateService,
        private \App\Services\Validate\LogoutService $logoutService
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->only('ID_card_number', 'password');

        // call the service and response
        return $this->authenticateService->authenticateUser($credentials);
    }

    public function logout(Request $request)
    {
        $logout = $this->logoutService->logoutUser($request);
        return $logout;
    }
}
