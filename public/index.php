<?php

require_once __DIR__ . "/../vendor/autoload.php";

$router = require_once __DIR__ . "/../routes/web.php";

$request = new App\Http\Request();

$router->resolve($request);
