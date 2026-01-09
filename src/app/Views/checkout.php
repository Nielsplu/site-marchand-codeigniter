<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Paiement - TapisMarket</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="<?= base_url('Styles/style.css?v=' . time()) ?>">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<header>
    <div class="header-left">
        <a href="<?= base_url('/') ?>" class="logo-container">
            <span>TapisMarket</span>
        </a>
    </div>
    <div class="header-actions">
       <span style="font-weight: 600;">Paiement Sécurisé</span>
    </div>
</header>
<main>
    <div class="section-container">
        <h2 style="margin-bottom: 30px;">Validation de la commande</h2>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
            <!-- Formulaire -->
            <div>
                 <?php if (isset($validation)): ?>
                    <div style="background: #fee; padding: 15px; border-radius: 8px; margin-bottom: 20px; color: #cc0000;">
                        <?= $validation->listErrors() ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('checkout/process') ?>" method="post" class="checkout-form">
                    <?= csrf_field() ?>
                    
                    <div style="background: white; padding: 30px; border-radius: 12px; border: 1px solid #eee; margin-bottom: 30px;">
                        <h3 style="margin-bottom: 20px; font-size: 1.2rem;">📍 Adresse de livraison</h3>
                        <div class="form-group">
                            <label class="form-label">Adresse complète</label>
                            <input type="text" name="address" class="form-input" placeholder="123 Rue de la Paix" required value="<?= old('address') ?>">
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
                            <div class="form-group">
                                <label class="form-label">Code Postal</label>
                                <input type="text" name="zip" class="form-input" placeholder="75000" required value="<?= old('zip') ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Ville</label>
                                <input type="text" name="city" class="form-input" placeholder="Paris" required value="<?= old('city') ?>">
                            </div>
                        </div>
                    </div>

                        <div style="background: white; padding: 30px; border-radius: 12px; border: 1px solid #eee; margin-bottom: 30px;">
                        <h3 style="margin-bottom: 20px; font-size: 1.2rem;">💳 Paiement</h3>
                        
                        <div class="form-group">
                            <label class="form-label">Numéro de carte (16 chiffres)</label>
                            <input type="text" name="card_number" id="card_number" class="form-input" placeholder="0000000000000000" maxlength="16" pattern="\d{16}" title="16 chiffres exactement" required>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label class="form-label">Expiration (MM/YY)</label>
                                <input type="text" name="card_expiry" id="card_expiry" class="form-input" placeholder="MM/YY" maxlength="5" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">CVC (3 chiffres)</label>
                                <input type="text" name="card_cvc" id="card_cvc" class="form-input" placeholder="123" maxlength="3" pattern="\d{3}" title="3 chiffres exactement" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%; font-size: 1.1rem; padding: 15px;">Confirmer le paiement (<?= $cart->getFormattedTotal() ?>)</button>
                </form>
            </div>

            <!-- Mini Recap -->
            <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; height: fit-content; border: 1px solid #eee;">
                <h3 style="margin-bottom: 15px;">Résumé</h3>
                <?php foreach ($items as $item): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.9rem;">
                        <span><?= $item->quantity ?>x <?= esc($item->getProductName()) ?></span>
                        <span><?= $item->getFormattedSubtotal() ?></span>
                    </div>
                <?php endforeach; ?>
                <div style="border-top: 1px solid #ddd; margin: 15px 0;"></div>
                <div style="display: flex; justify-content: space-between; font-weight: 700;">
                    <span>Total à payer</span>
                    <span><?= $cart->getFormattedTotal() ?></span>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const cardInput = document.getElementById('card_number');
    const expiryInput = document.getElementById('card_expiry');
    const cvcInput = document.getElementById('card_cvc');

    // Force numeric input only for Card Number and CVC
    function forceNumeric(e) {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    }

    cardInput.addEventListener('input', forceNumeric);
    cvcInput.addEventListener('input', forceNumeric);

    // Auto-format Expiry Date with slash
    expiryInput.addEventListener('input', function(e) {
        let input = e.target.value.replace(/\D/g, ''); // Remove non-digits
        if (input.length > 2) {
            input = input.substring(0, 2) + '/' + input.substring(2, 4);
        }
        e.target.value = input;
    });

    // Backspace handling for expiry to allow deleting the slash naturally
    expiryInput.addEventListener('keydown', function(e) {
        if (e.key === 'Backspace' && this.value.length === 3) {
            this.value = this.value.substring(0, 2);
            e.preventDefault();
        }
    });
});
</script>
</body>
</html>
