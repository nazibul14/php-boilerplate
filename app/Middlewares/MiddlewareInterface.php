<?php
namespace App\Middlewares;

use App\Routing\Request;

interface MiddlewareInterface
{
    public function handle(Request $request);
}
