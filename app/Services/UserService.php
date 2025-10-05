<?php

namespace App\Services;

use App\Repositories\UserRepository;

class UserService
{

    private UserRepository $repo;

    public function __construct(UserRepository $repo)
    {
        $this->repo = $repo;
    }

    public function listUsers(): array
    {
        return $this->repo->getAllUsers();
    }

}
