<?php
namespace App\DTOs;

use App\Http\Requests\StoreUserRequest;

class CreateUserDTO{
    public string $name ; 
    public string $email ; 
    public string $password ; 

    public function __construct($name , $email , $password)
    {
      $this->name = $name ; 
      $this->email = $email; 
      $this->password = $password ; 
    }



    public static function fromRequest(StoreUserRequest $request){
     
    $data = $request->validated();
    return new self(

        $data['name'],
        $data['email'],
        $data['password']
    );
    
    }
}