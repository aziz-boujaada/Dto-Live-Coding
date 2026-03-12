<?php 

namespace App\Services;

use App\DTOs\GetUserDTO;
use App\Models\User;

class GetUserService {
    
   public function getUser(){
     $user = User::find(1) ;
     return GetUserDTO::fromUserModel($user);
   }
}