<?php

namespace Core;

class App
{
    public function __construct()
    {
        $router = new Router();
        $router->dispatch();
    }
}
