<?php

namespace App\DTOs\Auth;

use App\DTOs\BaseDTO;
use Illuminate\Support\Facades\Hash;

class RegisterUserDTO extends BaseDTO
{
    public string $name;

    public string $email;

    public string $password;

    public function __construct(object $request)
    {
        $this->name = (string) $request->name;
        $this->email = (string) $request->email;
        $this->password = Hash::make((string) $request->password);
    }
}
