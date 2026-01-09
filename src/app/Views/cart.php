<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Mon Panier - TapisMarket</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="<?= base_url('Styles/style.css?v=' . time()) ?>">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <header>
        <div class="header-left">
            <a href="<?= base_url('/') ?>" class="logo-container">
                <!-- Assuming logo exists at public/images/Logo.png based on HTML, 
                 but keeping text fallback or adjust path if necessary. 
                 accueil.php just has text "TapisMarket". Let's stick to text to be safe or use what was in Panier.html but with base_url -->
                <!-- <img src="<?= base_url('images/Logo.png') ?>" alt="Logo" class="logo-img" /> -->
                <span>TapisMarket</span>
            </a>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="<?= base_url('/') ?>">Accueil</a></li>
                <li><a href="<?= base_url('catalogue') ?>">Catalogue</a></li>
                <li><a href="<?= base_url('profil') ?>">Mon Compte</a></li>
            </ul>
        </nav>
        <div class="header-actions">
            <a href="<?= base_url('cart') ?>" class="btn-icon">
                <img src="https://cdn-icons-png.flaticon.com/512/3144/3144456.png" style="width:24px" alt="Panier" />
                <?= view_cell('App\Cells\CartBadge::show') ?>
            </a>
            <a href="<?= base_url('auth/login') ?>" class="btn-primary">Connexion</a>
        </div>
    </header>

    <main>
        <?php if (!empty($items)): ?>
            <div class="section-container" style="padding-bottom: 20px;">
                <?php if (session()->getFlashdata('error')): ?>
                    <div style="background: #fee; color: #c00; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500;">
                        ⚠️ <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>
                <h2 style="font-size:2rem;">Votre Panier (<?= count($items) ?>)</h2>
            </div>

            <div class="section-container" style="padding-top:0;">
                <div class="cart-layout">
                    <div class="cart-items">
                        <?php foreach ($items as $item): ?>
                            <div class="cart-item">
                                <img src="<?= $item->getProductImage() ?>" alt="<?= esc($item->getProductName()) ?>" class="cart-img">
                                <div style="flex:1;">
                                    <h3 style="font-size:1.1rem; font-weight:700;"><a href="<?= $item->getProductLink() ?>" style="color:inherit; text-decoration:none;"><?= esc($item->getProductName()) ?></a></h3>
                                    <!-- <p style="color:#666; font-size: 0.9rem;">Dimensions ou options ici</p> -->
                                    <a href="<?= base_url('cart/remove/' . $item->product_id) ?>" style="color:#cc0000; font-size:0.85rem; text-decoration:underline;">Supprimer</a>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-weight: 700; font-size:1.1rem;"><?= $item->getFormattedSubtotal() ?></div>
                                    <form action="<?= base_url('cart/update') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= $item->product_id ?>">
                                        <select name="quantity" onchange="this.form.submit()" style="margin-top:5px; padding: 4px; border-radius:4px;">
                                            <?php 
                                            // Limite la quantité sélectionnable au stock disponible (max 10 pour l'UX par défaut, mais respecte le stock)
                                            $maxQty = ($item->stock_available < 10) ? $item->stock_available : 10;
                                            // S'assurer qu'au moins 1 est toujours sélectionnable même si stock buggé à 0 (devrait être géré en amont mais sécurité UX)
                                            $maxQty = max(1, $maxQty);
                                            
                                            for ($i = 1; $i <= $maxQty; $i++): 
                                            ?>
                                                <option value="<?= $i ?>" <?= ($item->quantity == $i) ? 'selected' : '' ?>><?= $i ?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="cart-summary">
                        <h3 style="margin-bottom: 20px; font-size:1.3rem;">Récapitulatif</h3>
                        <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                            <span>Sous-total</span>
                            <span><?= $cart->getFormattedTotal() ?></span>
                        </div>
                        <!-- Vous pouvez ajouter la logique de livraison ici -->
                        <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                            <span>Livraison</span>
                            <span style="color:green;">Gratuite</span>
                        </div>
                        <div style="border-top:1px solid #eee; margin:15px 0;"></div>
                        <div style="display:flex; justify-content:space-between; font-weight:800; font-size:1.2rem; margin-bottom:20px;">
                            <span>Total</span>
                            <span><?= $cart->getFormattedTotal() ?></span>
                        </div>
                        <a href="<?= base_url('checkout') ?>" class="btn-primary" style="width: 100%; display:block; text-align:center; text-decoration:none;">Passer la commande</a>
                        <p style="text-align: center; margin-top: 15px; font-size: 0.8rem; color: #888;">🔒 Paiement 100% sécurisé</p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-cart-container" style="display: flex; flex-direction: column; justify-content: center; align-items: center; min-height: 60vh; text-align: center; padding: 20px;">
                <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png" alt="Panier vide" style="width: 120px; opacity: 0.3; margin-bottom: 20px;">
                <h2 style="font-size: 1.8rem; color: var(--primary); margin-bottom: 10px;">Votre panier est vide</h2>
                <p style="color: var(--text-muted); margin-bottom: 30px; max-width: 400px;">Il semble que vous n'ayez pas encore trouvé votre bonheur. Explorez notre catalogue pour dénicher des merveilles.</p>
                <a href="<?= base_url('catalog') ?>" class="btn-primary" style="padding: 12px 30px;">Parcourir le catalogue</a>
            </div>
        <?php endif; ?>
    </main>

    <footer class="footer-dark">
        <div class="footer-container">
            <div class="footer-col">
                <h3>À propos</h3>
                <p>Votre marketplace de confiance pour découvrir et acheter des tapis d’exception. Qualité et
                    authenticité garanties.</p>
            </div>
            <div class="footer-col">
                <h3>Liens</h3>
                <ul class="footer-links">
                    <li><a href="<?= base_url('catalogue') ?>">Catalogue</a></li>
                    <li><a href="<?= base_url('auth/login') ?>">Espace Vendeur</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Légal</h3>
                <ul class="footer-links">
                    <li><a href="#">CGV</a></li>
                    <li><a href="#">Confidentialité</a></li>
                    <li><a href="#">Mentions légales</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Contact</h3>
                <ul class="footer-links">
                    <li>📍 123 Avenue des Tapis, Paris</li>
                    <li>✉️ contact@tapismarket.fr</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 TapisMarket. Tous droits réservés.</p>
        </div>
    </footer>

</body>

</html>