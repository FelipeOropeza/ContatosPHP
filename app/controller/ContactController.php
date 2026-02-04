<?php

namespace App\Controller;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use App\Repository\ContactRepository;
use App\Model\Contact;

class ContactController extends Controller
{
    private $contactRepository;

    public function __construct(ContactRepository $contactRepository)
    {
        $this->contactRepository = $contactRepository;
    }

    public function index(Request $request, Response $response, $args)
    {
        $contatos = $this->contactRepository->findAll();
        $html = parent::render('index', [
            'title' => 'Lista de Contatos',
            'contatos' => $contatos
        ]);

        $response->getBody()->write($html);
        return $response;
    }

    public function store(Request $request, Response $response, $args)
    {
        $data = $request->getParsedBody();

        $contact = new Contact();
        $contact->setNome($data['nome']);
        $contact->setEmail($data['email']);
        $contact->setTelefone($data['telefone']);

        $this->contactRepository->create($contact);

        return $response
            ->withHeader('Location', '/contatos')
            ->withStatus(302);
    }
}
