<?php

declare(strict_types=1);

namespace App\Entity;

class Users{
    private ?int $user_id = null;
    private string $firstname;
    private string $lastname;
    private int $login;
    private string $password;




    public function getUserId(): ?int
    {
        return $this->user_id;
    }


    public function setUserId(?int $user_id): self
    {
        $this->user_id = $user_id;

        return $this;
    }


    public function getFirstname(): string
    {
        return $this->firstname;
    }


    public function setFirstname(string $firstname): self
    {
        $this->firstname = $firstname;

        return $this;
    }


    public function getLastname(): string
    {
        return $this->lastname;
    }


    public function setLastname(string $lastname): self
    {
        $this->lastname = $lastname;

        return $this;
    }


    public function getLogin(): int
    {
        return $this->login;
    }


    public function setLogin(int $login): self
    {
        $this->login = $login;

        return $this;
    }


    public function getPassword(): string
    {
        return $this->password;
    }


    public function setPassword(string $password): self
    {
        $this->password = $password;

        return $this;
    }
}