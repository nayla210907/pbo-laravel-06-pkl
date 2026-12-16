<?php

namespace App\Domain\PKL\Participants;

use InvalidArgumentException;

/**
 * Abstract base class representing a participant involved in the PKL workflow.
 */
abstract class Participant
{
    private bool $active;

    public function __construct(
        protected readonly int $id,
        protected string $name,
        protected string $email,
        bool $active = true
    ) {
        $trimmedName = trim($name);
        if ($trimmedName === '') {
            throw new InvalidArgumentException('Nama partisipan tidak boleh kosong.');
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Format email partisipan tidak valid: {$email}");
        }

        $this->name = $trimmedName;
        $this->email = strtolower(trim($email));
        $this->active = $active;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function activate(): void
    {
        $this->active = true;
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    abstract public function getRoleLabel(): string;

    /**
     * @return list<string>
     */
    abstract public function getCapabilities(): array;

    /**
     * Polymorphic profile summary using overridden methods from subclasses.
     *
     * @return array<string, mixed>
     */
    public function getProfileSummary(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role_label' => $this->getRoleLabel(),
            'active' => $this->active,
            'capabilities' => $this->getCapabilities(),
        ];
    }
}
