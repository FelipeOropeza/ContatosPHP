<?php

namespace App\Repository;

use App\Database\Connection;
use App\Model\Contact;
use \PDO;

class ContactRepository
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Connection::getConnection();
    }

    public function findAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM contatos");
        return $stmt->fetchAll(PDO::FETCH_CLASS, Contact::class);
    }

    public function create(Contact $contact)
    {
        $stmt = $this->pdo->prepare("INSERT INTO contatos (nome, email, telefone) VALUES (:nome, :email, :telefone)");
        $stmt->bindValue(':nome', $contact->getNome());
        $stmt->bindValue(':email', $contact->getEmail());
        $stmt->bindValue(':telefone', $contact->getTelefone());

        return $stmt->execute();
    }
}
