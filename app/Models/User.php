<?php

namespace App\Models;

class User
{

    public string $name;

    public string $email;

    public function __construct(
      string $name,
      string $email
    ) {
        $this->email = $email;
        $this->name = $name;
    }

}
