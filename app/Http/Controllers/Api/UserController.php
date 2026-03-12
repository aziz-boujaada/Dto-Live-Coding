<?php

namespace App\Http\Controllers\Api;

use App\DTOs\CreateUserDTO;
use App\DTOs\GetUserDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Services\CreateUserService;
use App\Services\GetUserService;
use Illuminate\Http\Request;

class UserController extends Controller
{

private CreateUserService $userService;

public function __construct(CreateUserService  $userService)
{
    $this->userService = $userService;
}
    /**
     * Display a listing of the resource.
     */
    public function index(GetUserService $userservice)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'this user info',
            'user' => $userservice->getUser()
        ],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $dto = CreateUserDTO::fromRequest($request);
        $user = $this->userService->storeUser($dto);

         return response()->json([
          'success' => 'true' , 
          'message' => 'user created',
          'user' => $user
      ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
