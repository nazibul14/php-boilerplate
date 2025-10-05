<?php

namespace App\Controllers;

use App\Routing\Request;
use App\Routing\Response;
use App\Services\UserService;

class UserController
{

    private UserService $service;

    public function __construct(UserService $service) {
        $this->service = $service;
    }

    /**]
     * @return void
     */
    public function index(Request $req, Response $res)
    {
        $users = $this->service->listUsers();
        return $res->setStatus(200)->json($users);
    }
}