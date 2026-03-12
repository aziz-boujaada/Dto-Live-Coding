<?php

namespace App\DTOs;

use App\Models\User;

readonly class GetUserDTO
{
    public string $name;
    public string $email;

    public function __construct(string $name, string $email)
    {
        $this->name = $name;
        $this->email = $email;
    }


    public static function fromUserModel(User $user)
    {

        return new self(
            $user->name,
            $user->email
        );
    }
}
