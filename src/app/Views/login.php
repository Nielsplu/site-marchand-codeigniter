<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Connexion - TapisMarket</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?= base_url('Styles/style.css') ?>">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#fdfcf8',
                        accent: '#b4690e',
                        'accent-light': '#d98d2e',
                        primary: '#111827',
                        muted: '#64748b',
                        border: '#e2e8f0'
                    }
                }
            }
        }
    </script>
</head>
<body class="h-screen flex flex-col overflow-hidden">
    <header>
        <div class="header-left">
            <a href="<?= base_url('/') ?>" class="logo-container">
                <span>TapisMarket</span>
            </a>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="<?= base_url('/') ?>">Accueil</a></li>
                <li><a href="<?= base_url('catalog') ?>">Catalogue</a></li> 
                <li>
                    <?php if(session()->has('user')): ?>
                        <a href="#">Mon Compte</a>
                    <?php else: ?>
                        <a href="<?= base_url('auth/login') ?>">Mon Compte</a>
                    <?php endif; ?>
                </li>
            </ul>
        </nav>
        <div class="header-actions">
            <!-- Icone Panier -->
            <a href="#" class="btn-icon" aria-label="Panier">
                <img src="https://cdn-icons-png.flaticon.com/512/3144/3144456.png" style="width:24px" alt="Panier" />
                <span class="badge-count">0</span>
            </a>
            <?php if(session()->has('user')): ?>
                <span class="text-sm font-semibold text-primary mr-4">Bonjour, <?= esc(session('user')->firstname) ?></span>
                <a href="<?= base_url('auth/logout') ?>" class="btn-primary"><span>Déconnexion</span></a>
            <?php else: ?>
                <a href="<?= base_url('auth/login') ?>" class="btn-primary"><span>Connexion</span></a>
            <?php endif; ?>
        </div>
    </header>
    <div class="flex-1 flex overflow-hidden">
        <div class="hidden lg:block w-1/2 bg-cover bg-center" style="background-image: url('https://www.souffleinterieur.com/cdn/shop/files/tapis-salon-bleu-rectangulaire-salgueiro-rugs-souffle-d-interieur-2.jpg?v=1767337227&width=1214');"></div>
        <div class="w-full lg:w-1/2 flex items-center justify-center bg-cream overflow-y-auto">
            <div class="w-full max-w-md px-8 py-12">
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Bon retour !</h1>
                <p class="text-muted mb-8">Saisissez vos identifiants pour accéder à votre compte.</p>
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline"><?= session()->getFlashdata('error') ?></span>
                    </div>
                <?php endif; ?>
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline"><?= session()->getFlashdata('success') ?></span>
                    </div>
                <?php endif; ?>
                <form action="<?= base_url('auth/login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-5">
                        <label for="email" class="block text-sm font-semibold mb-2">Email</label>
                        <input type="email" name="email" id="email" class="w-full px-4 py-3 rounded-lg border border-border focus:outline-none focus:border-accent bg-white" placeholder="exemple@mail.com" value="<?= old('email') ?>" required>
                    </div>
                    <div class="mb-5">
                        <label for="password" class="block text-sm font-semibold mb-2">Mot de passe</label>
                        <input type="password" name="password" id="password" class="w-full px-4 py-3 rounded-lg border border-border focus:outline-none focus:border-accent bg-white" placeholder="••••••••" required>
                    </div>
                    <div class="mb-6 text-right">
                        <a href="#" class="text-sm text-muted underline hover:text-accent">Mot de passe oublié ?</a>
                    </div>
                    <button type="submit" class="w-full btn-primary" style="width: 100%; border-radius: 8px; justify-content: center;">Se connecter</button>
                </form>
                <div class="mt-8 text-center text-sm text-muted">
                    Pas encore de compte ? <a href="<?= base_url('auth/register') ?>" class="text-accent font-semibold hover:underline">Créer un compte</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
