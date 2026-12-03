<?php

declare(strict_types=1);

namespace App\Entity;

class Reservations{
    private ?int $id;
    private int $bike_id;
    private int $es_num;
    private int $res_date;
    private int $start_date;
    private int	$end_date;
    private string $status;



    public function getId()
    {
        return $this->id;
    }


    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }


    public function getBike_id()
    {
        return $this->bike_id;
    }


    public function setBike_id($bike_id)
    {
        $this->bike_id = $bike_id;

        return $this;
    }


    public function getEs_num()
    {
        return $this->es_num;
    }


    public function setEs_num($es_num)
    {
        $this->es_num = $es_num;

        return $this;
    }


    public function getRes_date()
    {
        return $this->res_date;
    }


    public function setRes_date($res_date)
    {
        $this->res_date = $res_date;

        return $this;
    }


    public function getStart_date()
    {
        return $this->start_date;
    }


    public function setStart_date($start_date)
    {
        $this->start_date = $start_date;

        return $this;
    }


    public function getEnd_date()
    {
        return $this->end_date;
    }


    public function setEnd_date($end_date)
    {
        $this->end_date = $end_date;

        return $this;
    }


    public function getStatus()
    {
        return $this->status;
    }


    public function setStatus($status)
    {
        $this->status = $status;

        return $this;
    }
}