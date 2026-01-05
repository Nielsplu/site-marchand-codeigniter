<?php

namespace App\Traits;

trait EtoilesTrait
{
    protected function genererHtmlEtoiles($note): string
    {
        $noteArrondie = (int) round($note ?? 0);
        $noteFinale = max(0, min(5, $noteArrondie));

        if ($noteFinale <= 0) {
            return '<span class="text-gray-300 text-[10px] italic cursor-help" title="Aucune note pour le moment">Aucun avis</span>';
        }

        $html = '<div class="flex items-center text-base" title="Note : ' . $noteArrondie . '/5">';
        for ($i = 1; $i <= 5; $i++) {
            $html .= ($i <= $noteFinale) 
                ? '<span class="text-orange-400">★</span>' 
                : '<span class="text-gray-200">★</span>';
        }
        $html .= '</div>';

        return $html;
    }
}