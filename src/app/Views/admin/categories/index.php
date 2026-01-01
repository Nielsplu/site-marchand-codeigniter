<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= esc($titre) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
                        border: '#eef2f6'
                    },
                    fontFamily: {
                        sans: ['Onest', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    borderRadius: {
                        'xl': '16px',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-cream text-primary font-sans antialiased h-screen flex overflow-hidden">

    <aside class="w-64 bg-white border-r border-border flex flex-col shadow-lg z-20">
        <div class="h-24 flex items-center px-8 border-b border-border">
            <span class="font-serif text-2xl font-bold text-primary">
                <span class="text-accent">Admin</span>Market
            </span>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="<?= site_url('admin') ?>" class="flex items-center gap-3 px-4 py-3 text-muted hover:bg-cream hover:text-accent rounded-xl transition-all">
                📊 Tableau de bord
            </a>
            <a href="<?= site_url('admin/categories') ?>" class="flex items-center gap-3 px-4 py-3 bg-cream text-accent font-semibold rounded-xl transition-all shadow-sm">
                🏷️ Catégories
            </a>
            <a href="<?= site_url('admin/produits') ?>" class="flex items-center gap-3 px-4 py-3 text-muted hover:bg-cream hover:text-accent rounded-xl transition-all">
                📦 Produits
            </a>
            <a href="<?= site_url('admin/utilisateurs') ?>" class="flex items-center gap-3 px-4 py-3 text-muted hover:bg-cream hover:text-accent rounded-xl transition-all">
                👥 Utilisateurs
            </a>
        </nav>
        <div class="p-4 border-t border-border">
            <a href="<?= site_url('logout') ?>" class="flex items-center justify-center gap-2 w-full py-3 text-red-500 hover:bg-red-50 rounded-xl transition-all font-medium">
                Déconnexion
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <header class="h-24 bg-white/80 backdrop-blur-md border-b border-border flex justify-between items-center px-8 sticky top-0 z-10">
            <div>
                <h1 class="font-serif text-3xl font-bold text-primary">Catégories</h1>
                <p class="text-muted text-sm mt-1">Gérez l'organisation de votre catalogue</p>
            </div>
            <div class="flex items-center gap-4">
                <a href="<?= site_url('/') ?>" class="text-sm font-medium text-muted hover:text-primary transition">Retour au site</a>
                <a href="<?= site_url('admin/categories/ajouter') ?>" class="bg-primary hover:bg-gray-800 text-white px-6 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-1">
                    + Nouvelle Catégorie
                </a>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8">
            
            <?php if (session()->getFlashdata('success')): ?>
                <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-xl mb-6 flex items-center gap-3">
                    ✅ <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-xs uppercase text-muted font-semibold tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Nom de la catégorie</th>
                            <th class="px-6 py-4">Lien (Slug)</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <?php foreach ($categories as $cat): ?>
                        <tr class="hover:bg-cream transition-colors group">
                            <td class="px-6 py-4">
                                <span class="font-serif text-lg font-semibold text-primary"><?= esc($cat->nom) ?></span>
                            </td>
                            <td class="px-6 py-4 text-muted italic text-sm">
                                /<?= esc($cat->alias) ?>
                            </td>
                            <td class="px-6 py-4 text-right space-x-4">
                                <a href="<?= site_url('admin/categories/editer/' . $cat->id_categorie) ?>" class="text-accent font-medium hover:underline">Modifier</a>
                                <a href="<?= site_url('admin/categories/supprimer/' . $cat->id_categorie) ?>" 
                                   class="text-red-400 hover:text-red-600 font-medium hover:underline"
                                   onclick="return confirm('Suppression irréversible ?')">Supprimer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>