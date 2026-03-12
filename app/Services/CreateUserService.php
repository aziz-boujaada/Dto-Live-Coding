<?php
namespace App\Services;

use App\DTOs\CreateUserDTO;
use App\DTOs\GetUserDTO;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateUserService{

  public function storeUser(CreateUserDTO $createUserDTO){
   
      $user = User::create([
        'name' => $createUserDTO->name,
        'email'=> $createUserDTO->email,
        'password' => Hash::make($createUserDTO->password)
      ]);



     return new GetUserDTO($user->name , $user->email);
  }
}