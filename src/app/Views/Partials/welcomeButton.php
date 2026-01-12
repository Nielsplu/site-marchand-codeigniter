
<?php
/**
 * Partial: Welcome Button (Reproduction de .btn-primary en Tailwind)
 * Ce partial réutilise le design du bouton de connexion.
 * 
 * Variables attendues :
 *  - $url (string) : Lien de destination (ex: base_url('/login'))
 *  - $label (string) : Texte du bouton (ex: "Connexion")
 *  - $customClass (string, optionnel) : Classes supplémentaires ou overrides (ex: "px-[30px] py-[15px]")
 */

$url = $url ?? '#';
$label = $label ?? 'Button';
$padding = $padding ?? 'px-[28px] py-[14px]'; // Padding par défaut extrait
$customClass = $customClass ?? ''; 
$tag = $tag ?? 'a'; // 'a' ou 'button'
$type = $type ?? 'button'; // type pour le bouton (submit, button, reset)
$onclick = $onclick ?? '';

?>

<<?= $tag ?> 
   <?php if ($tag === 'a'): ?> href="<?= $url ?>" <?php else: ?> type="<?= $type ?>" <?php endif; ?>
   <?php if (!empty($onclick)): ?> onclick="<?= $onclick ?>" <?php endif; ?>
   class="inline-flex items-center justify-center gap-2 
          bg-[#111827] text-white font-semibold font-['Onest',sans-serif]
          rounded-full
          shadow-[0_4px_12px_rgba(0,0,0,0.1)] 
          transition-all duration-300 ease-[cubic-bezier(0.25,0.8,0.25,1)] 
          hover:bg-[#374151] hover:-translate-y-[3px] hover:shadow-[0_8px_20px_rgba(0,0,0,0.2)]
          <?= $padding ?> 
          <?= $customClass ?>">
    
    <span><?= $label ?></span>
</<?= $tag ?>>