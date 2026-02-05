<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Contact;
use \PDO;

/**
 * Class ContactRepository
 * Handles data access for Contact entities.
 */
class ContactRepository
{
    /**
     * @param PDO $pdo The database connection.
     */
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Fetches all contacts from the database.
     * @return Contact[]
     */
    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM contatos");
        return $stmt->fetchAll(PDO::FETCH_CLASS, Contact::class);
    }

    /**
     * Creates a new contact in the database.
     * @param Contact $contact The contact to create.
     * @return bool True on success, false on failure.
     */
    public function create(Contact $contact): bool
    {
        $stmt = $this->pdo->prepare("INSERT INTO contatos (nome, email, telefone) VALUES (:nome, :email, :telefone)");
        $stmt->bindValue(':nome', $contact->getNome());
        $stmt->bindValue(':email', $contact->getEmail());
        $stmt->bindValue(':telefone', $contact->getTelefone());

        return $stmt->execute();
    }
}
