<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Categorie extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [];

    //image par default
    public function getImage()
    {
        if (!empty($this->attributes['image_url'])) {
            return $this->attributes['image_url'];
        }
        
        return ;
    }
}