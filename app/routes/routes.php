<?php

use Slim\App;
use App\Controller\ContactController;
use App\Repository\ContactRepository;

return function (App $app) {
    $app->get('/', function ($request, $response, $args) {
        return $response
            ->withHeader('Location', '/contatos')
            ->withStatus(302);
    });

    $app->get('/contatos', function ($request, $response, $args) {
        $contactRepository = new ContactRepository();
        $contactController = new ContactController($contactRepository);
        return $contactController->index($request, $response, $args);
    });

    $app->post('/contatos', function ($request, $response, $args) {
        $contactRepository = new ContactRepository();
        $contactController = new ContactController($contactRepository);
        return $contactController->store($request, $response, $args);
    });
};