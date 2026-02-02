<?php

namespace App\Controller;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

class ContactController extends Controller
{
    public function index(Request $request, Response $response, $args)
    {
       parent::render('index', ['title' => 'Lista de Contatos']);
    }   
}