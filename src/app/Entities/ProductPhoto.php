<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use App\Traits\ImageTrait; 

class ProductPhoto extends Entity
{
    use ImageTrait;

    protected $casts = [
        'product_id'    => 'integer',
        'id'            => 'integer',
        'display_order' => 'integer', 
    ];

    // Returns the image URL
    public function getSrc(): string
    {
        $file = $this->attributes['file_name'] ?? null;
        if (!$file) return '';
        
        // Organized structure: products/{id}/{file}
        return $this->getImageUrl('products/' . $this->attributes['product_id'] . '/' . $file);
    }

    // Checks if the photo is the main one
    public function isMain(): bool
    {
        return isset($this->attributes['display_order']) && $this->attributes['display_order'] == 1;
    }

}