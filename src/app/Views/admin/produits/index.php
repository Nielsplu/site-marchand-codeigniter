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

    <aside class="w-64 bg-white border-r border-border flex flex-col shadow-lg z-20 hidden md:flex">
        <div class="h-24 flex items-center px-8 border-b border-border">
            <span class="font-serif text-2xl font-bold text-primary"><span class="text-accent">Admin</span>Market</span>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="<?= site_url('admin') ?>" class="flex items-center gap-3 px-4 py-3 text-muted hover:bg-cream hover:text-accent rounded-xl transition-all">📊 Tableau de bord</a>
            <a href="<?= site_url('admin/categories') ?>" class="flex items-center gap-3 px-4 py-3 text-muted hover:bg-cream hover:text-accent rounded-xl transition-all">🏷️ Catégories</a>
            <a href="<?= site_url('admin/produits') ?>" class="flex items-center gap-3 px-4 py-3 bg-cream text-accent font-semibold rounded-xl transition-all shadow-sm">📦 Produits</a>
            <a href="<?= site_url('admin/utilisateurs') ?>" class="flex items-center gap-3 px-4 py-3 text-muted hover:bg-cream hover:text-accent rounded-xl transition-all">👥 Utilisateurs</a>
        </nav>
        <div class="p-4 border-t border-border"><a href="<?= site_url('logout') ?>" class="flex items-center justify-center gap-2 w-full py-3 text-red-500 hover:bg-red-50 rounded-xl transition-all font-medium">Déconnexion</a></div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        <header class="h-24 bg-white/80 backdrop-blur-md border-b border-border flex justify-between items-center px-8 sticky top-0 z-10">
            <div>
                <h1 class="font-serif text-3xl font-bold text-primary">Modération Produits</h1>
                <p class="text-muted text-sm mt-1">Validez la conformité des articles</p>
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
            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-50 text-red-800 px-6 py-4 rounded-xl border border-red-200">❌ <?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <?php if (!empty($produitsEnAttente)): ?>
            <div class="bg-white rounded-xl shadow-md border-2 border-red-100 overflow-hidden">
                <div class="bg-red-50 px-6 py-4 border-b border-red-100 flex items-center gap-2">
                    <span class="animate-pulse">🔴</span> 
                    <h3 class="font-bold text-red-800">En attente de validation</h3>
                </div>
                <div class="p-6 grid gap-6">
                    <?php foreach ($produitsEnAttente as $prod): ?>
                    <div class="flex flex-col xl:flex-row items-center gap-6 p-4 border border-border rounded-xl hover:shadow-md transition-shadow bg-white">
                        
                        <div class="flex-1 w-full">
                            <h4 class="font-serif text-xl font-bold text-primary"><?= esc($prod->titre) ?></h4>
                            <div class="flex flex-wrap gap-4 mt-2 text-sm text-muted">
                                <span>Vendeur: <strong class="text-primary"><?= esc($prod->nom_boutique) ?></strong></span>
                                <span>Prix: <strong class="text-accent"><?= number_format($prod->prix, 2) ?> €</strong></span>
                                <span>Date: <?= date('d/m/Y', strtotime($prod->date_creation)) ?></span>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row items-center gap-4 w-full xl:w-auto mt-4 xl:mt-0">
                            
                            <a href="<?= site_url('admin/produits/valider/' . $prod->id_produit) ?>" 
                               class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg font-bold shadow transition flex items-center gap-2 w-full sm:w-auto justify-center">
                               <span>✅</span> Valider
                            </a>

                            <form action="<?= site_url('admin/produits/refuser/' . $prod->id_produit) ?>" method="post" class="flex gap-2 w-full sm:w-auto">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="POST">
                                
                                <input type="text" name="motif" 
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-200 outline-none shadow-sm" 
                                       placeholder="Motif (Optionnel)">
                                
                                <button type="submit" 
                                        class="bg-white text-red-600 border border-red-200 hover:bg-red-50 px-4 py-2 rounded-lg font-bold transition shadow-sm">
                                    Refuser
                                </button>
                            </form>
                        </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-border font-bold text-muted uppercase text-xs tracking-wider">Catalogue Global</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[600px]">
                        <thead class="bg-white border-b border-border">
                            <tr class="text-xs uppercase text-muted">
                                <th class="px-6 py-3">Produit</th>
                                <th class="px-6 py-3">Vendeur</th>
                                <th class="px-6 py-3">Statut</th>
                                <th class="px-6 py-3">Prix</th>
                                <th class="px-6 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border text-sm">
                            <?php foreach ($tousLesProduits as $prod): ?>
                            <tr class="hover:bg-cream transition-colors">
                                <td class="px-6 py-4 font-semibold text-primary"><?= esc($prod->titre) ?></td>
                                <td class="px-6 py-4 text-muted"><?= esc($prod->nom_boutique) ?></td>
                                <td class="px-6 py-4">
                                    <?php if($prod->statut_produit === 'APPROUVE'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">En ligne</span>
                                    <?php elseif($prod->statut_produit === 'REFUSE'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Refusé</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">En attente</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 font-mono font-medium text-accent"><?= number_format($prod->prix, 2) ?> €</td>
                                <td class="px-6 py-4">
                                    <a href="<?= site_url('admin/produits/supprimer/' . $prod->id_produit) ?>" onclick="return confirm('Supprimer ?')" class="text-red-400 hover:text-red-600 font-bold text-lg">🗑️</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 bg-gray-50 flex justify-center"><?= $pager->links() ?></div>
            </div>

        </div>
    </main>
</body>
</html>