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
                    colors: { cream: '#fdfcf8', accent: '#b4690e', primary: '#111827', muted: '#64748b', border: '#eef2f6' },
                    fontFamily: { sans: ['Onest', 'sans-serif'], serif: ['Playfair Display', 'serif'] },
                    borderRadius: { 'xl': '16px' }
                }
            }
        }
    </script>
</head>
<body class="bg-cream text-primary font-sans antialiased h-screen flex overflow-hidden">

    <aside class="w-64 bg-white border-r border-border flex flex-col shadow-lg z-20">
        <div class="h-24 flex items-center px-8 border-b border-border">
            <span class="font-serif text-2xl font-bold text-primary"><span class="text-accent">Admin</span>Market</span>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="<?= site_url('admin') ?>" class="flex items-center gap-3 px-4 py-3 text-muted hover:bg-cream hover:text-accent rounded-xl transition-all">📊 Tableau de bord</a>
            <a href="<?= site_url('admin/categories') ?>" class="flex items-center gap-3 px-4 py-3 text-muted hover:bg-cream hover:text-accent rounded-xl transition-all">🏷️ Catégories</a>
            <a href="<?= site_url('admin/produits') ?>" class="flex items-center gap-3 px-4 py-3 text-muted hover:bg-cream hover:text-accent rounded-xl transition-all">📦 Produits</a>
            <a href="<?= site_url('admin/utilisateurs') ?>" class="flex items-center gap-3 px-4 py-3 bg-cream text-accent font-semibold rounded-xl transition-all shadow-sm">👥 Utilisateurs</a>
        </nav>
        <div class="p-4 border-t border-border"><a href="<?= site_url('logout') ?>" class="flex items-center justify-center gap-2 w-full py-3 text-red-500 hover:bg-red-50 rounded-xl transition-all font-medium">Déconnexion</a></div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        <header class="h-24 bg-white/80 backdrop-blur-md border-b border-border flex justify-between items-center px-8 sticky top-0 z-10">
            <div>
                <h1 class="font-serif text-3xl font-bold text-primary">Utilisateurs</h1>
                <p class="text-muted text-sm mt-1">Gérez les comptes clients et vendeurs</p>
            </div>
            <a href="<?= site_url('/') ?>" class="text-sm font-medium text-muted hover:text-primary">Retour au site</a>
        </header>

        <div class="flex-1 overflow-y-auto p-8 space-y-8">

            <?php if (session()->getFlashdata('success')): ?>
                <div class="bg-green-50 text-green-800 px-6 py-4 rounded-xl border border-green-200">✅ <?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('warning')): ?>
                <div class="bg-orange-50 text-orange-800 px-6 py-4 rounded-xl border border-orange-200">⚠️ <?= session()->getFlashdata('warning') ?></div>
            <?php endif; ?>

            <?php if (!empty($vendeursEnAttente)): ?>
            <div class="bg-white rounded-xl shadow-md border-2 border-orange-100 overflow-hidden">
                <div class="bg-orange-50 px-6 py-4 border-b border-orange-100 flex items-center gap-2">
                    <span>⚠️</span> <h3 class="font-bold text-orange-800">Candidatures Vendeurs</h3>
                </div>
                <div class="p-6">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs uppercase text-orange-800 border-b border-orange-100">
                                <th class="pb-3 pl-2">Boutique</th>
                                <th class="pb-3">SIRET</th>
                                <th class="pb-3">Email</th>
                                <th class="pb-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-orange-50">
                            <?php foreach ($vendeursEnAttente as $vendeur): ?>
                            <tr>
                                <td class="py-4 pl-2 font-bold text-primary"><?= esc($vendeur->nom_boutique) ?></td>
                                <td class="py-4 font-mono text-muted"><?= esc($vendeur->siret) ?></td>
                                <td class="py-4 text-sm text-muted"><?= esc($vendeur->email) ?></td>
                                <td class="py-4 flex gap-2">
                                    <a href="<?= site_url('admin/utilisateurs/valider/' . $vendeur->id_utilisateur) ?>" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-sm font-bold shadow transition" onclick="return confirm('Valider ce vendeur ?')">Accepter</a>
                                    <form action="<?= site_url('admin/utilisateurs/refuser/' . $vendeur->id_utilisateur) ?>" method="post" class="flex gap-2">
                                        <?= csrf_field() ?>
                                        <input type="text" name="motif" class="px-2 py-1.5 border border-border rounded-lg text-sm w-32 focus:ring-1 focus:ring-red-300" placeholder="Motif..." required>
                                        <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5 rounded-lg text-sm font-bold border border-red-100 transition">Refuser</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-border font-bold text-muted uppercase text-xs tracking-wider">Annuaire Complet</div>
                <table class="w-full text-left">
                    <thead class="bg-white border-b border-border">
                        <tr class="text-xs uppercase text-muted">
                            <th class="px-6 py-3">Identité</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3">Rôle</th>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border text-sm">
                        <?php foreach ($tousLesUtilisateurs as $user): ?>
                        <tr class="hover:bg-cream transition-colors">
                            <td class="px-6 py-4 font-semibold text-primary"><?= esc($user->nom) ?> <?= esc($user->prenom) ?></td>
                            <td class="px-6 py-4 text-muted"><?= esc($user->email) ?></td>
                            <td class="px-6 py-4">
                                <?php if($user->role === 'VENDEUR'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Vendeur</span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Client</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-muted"><?= date('d/m/Y', strtotime($user->date_inscription)) ?></td>
                            <td class="px-6 py-4">
                                <a href="<?= site_url('admin/utilisateurs/supprimer/' . $user->id_utilisateur) ?>" class="text-red-400 hover:text-red-600 font-bold" onclick="return confirm('Supprimer ?')">🗑️</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="p-4 bg-gray-50 flex justify-center"><?= $pager->links() ?></div>
            </div>

        </div>
    </main>
</body>
</html>