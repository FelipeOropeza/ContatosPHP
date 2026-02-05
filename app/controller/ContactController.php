<?php

declare(strict_types=1);

namespace App\Controller;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use App\Repository\ContactRepository;
use App\Model\Contact;

/**
 * Class ContactController
 * Handles HTTP requests related to contacts.
 */
class ContactController extends Controller
{
    /**
     * @param ContactRepository $contactRepository
     */
    public function __construct(private ContactRepository $contactRepository)
    {
    }

    /**
     * Renders the list of contacts.
     * @param Request $request
     * @param Response $response
     * @param array $args
     * @return Response
     */
    public function index(Request $request, Response $response, array $args): Response
    {
        $contatos = $this->contactRepository->findAll();
        $html = parent::render('index', [
            'title' => 'Lista de Contatos',
            'contatos' => $contatos
        ]);

        $response->getBody()->write($html);
        return $response;
    }

    /**
     * Creates a new contact.
     * @param Request $request
     * @param Response $response
     * @param array $args
     * @return Response
     */
    public function store(Request $request, Response $response, array $args): Response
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
