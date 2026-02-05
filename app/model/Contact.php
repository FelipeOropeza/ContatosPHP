<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Class Contact
 * Represents a contact entity.
 */
class Contact
{
    /**
     * @var int|null The unique identifier of the contact.
     */
    private ?int $id = null;

    /**
     * @var string The name of the contact.
     */
    private string $nome;

    /**
     * @var string The email address of the contact.
     */
    private string $email;

    /**
     * @var string The phone number of the contact.
     */
    private string $telefone;

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @param int $id
     */
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * @return string
     */
    public function getNome(): string
    {
        return $this->nome;
    }

    /**
     * @param string $nome
     */
    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }

    /**
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * @param string $email
     */
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    /**
     * @return string
     */
    public function getTelefone(): string
    {
        return $this->telefone;
    }

    /**
     * @param string $telefone
     */
    public function setTelefone(string $telefone): void
    {
        $this->telefone = $telefone;
    }
}
