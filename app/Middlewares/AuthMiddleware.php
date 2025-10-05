<?php

namespace App\Middlewares;

use App\Routing\Request;
use App\Routing\Response;

class AuthMiddleware
{

    public function handle(Request $request)
    {
        $token = $request->header('Authorization');
        if (!$token || $token !== 'Bearer secret-token') {
            (new Response())
              ->setStatus(401)
              ->json(['error' => 'Unauthorized']);
            exit;
        }
    }

}