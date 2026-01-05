<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;
use CodeIgniter\I18n\Time;
use App\Traits\EtoilesTrait;

class Avis extends Entity
{
    use EtoilesTrait;

    protected $dates = ['date_publication'];
    
    protected $casts = [
        'note'       => 'integer',
        'id_produit' => 'integer',
        'id_client'  => 'integer'
    ];

    // Retourne une représentation html en étoiles de la note
    public function getEtoiles(): string
    {
        return $this->genererHtmlEtoiles($this->note);
    }

    // Retourne un extrait du commentaire
    public function getExtraitCommentaire(int $longueur = 50): string
    {
        $texte = $this->attributes['commentaire'] ?? '';

        if (mb_strlen($texte) > $longueur) {
            return mb_substr($texte, 0, $longueur) . '...';
        }
        return $texte;
    }

    // Retourne la date de publication au format relatif
    public function getDateRelative(): string
    {
        return $this->date_publication->humanize();
    }

    // Vérifie si l'avis est publié ca pourra etre utilis pour l'admin
    public function estPublie(): bool
    {
        return $this->attributes['statut_moderation'] === 'PUBLIE';
    }

}