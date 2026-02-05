<?php

declare(strict_types=1);

use Slim\App;
use App\Controller\ContactController;

return function (App $app) {
    $app->get('/', function ($request, $response, $args) {
        return $response
            ->withHeader('Location', '/contatos')
            ->withStatus(302);
    });

    $app->get('/contatos', [ContactController::class, 'index']);
    $app->post('/contatos', [ContactController::class, 'store']);
};