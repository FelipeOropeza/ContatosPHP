<?php

namespace App\Controller;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

class ContactController extends Controller
{
    public function index(Request $request, Response $response, $args)
    {
        $html = parent::render('index', [
            'title' => 'Lista de Contatos'
        ]);

        $response->getBody()->write($html);
        return $response;
    }

    public function store(Request $request, Response $response, $args)
    {
        var_dump($request->getParsedBody());

        // return $response
        //     ->withHeader('Location', '/contatos')
        //     ->withStatus(302);
    }
}
