<?php

declare(strict_types=1);

namespace App\Entity;

class Bikes {
    private ?int $id;
    private int $registration_number;
    private string $availability;
    private string $photo;



    public function getId()
    {
        return $this->id;
    }


    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }


    public function getRegistration_number()
    {
        return $this->registration_number;
    }


    public function setRegistration_number($registration_number)
    {
        $this->registration_number = $registration_number;

        return $this;
    }


    public function getAvailability()
    {
        return $this->availability;
    }


    public function setAvailability($availability)
    {
        $this->availability = $availability;

        return $this;
    }


    public function getPhoto()
    {
        return $this->photo;
    }


    public function setPhoto($photo)
    {
        $this->photo = $photo;

        return $this;
    }
}