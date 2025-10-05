<?php

namespace App\Controllers;

use App\Services\UserService;

class UserController
{

    private UserService $service;

    public function __construct(UserService $service) {
        $this->service = $service;
    }

    public function index(): void
    {
        $users = $this->service->listUsers();
        header('Content-Type: application/json');
        echo json_encode($users);
    }
}