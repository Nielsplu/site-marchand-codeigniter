<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= esc($titre) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { cream: '#fdfcf8', accent: '#b4690e', primary: '#111827', muted: '#64748b', border: '#e2e8f0' },
                    fontFamily: { sans: ['Onest', 'sans-serif'], serif: ['Playfair Display', 'serif'] },
                    borderRadius: { 'xl': '16px', '2xl': '24px' }
                }
            }
        }
    </script>
</head>
<body class="bg-cream text-primary font-sans antialiased h-screen flex overflow-hidden">

    <aside class="w-72 bg-white border-r border-border flex flex-col shadow-xl z-30 hidden lg:flex">
        <div class="h-24 flex items-center px-8 border-b border-border bg-white/50 backdrop-blur">
            <span class="font-serif text-2xl font-bold text-primary tracking-tight"><span class="text-accent">Admin</span>Market</span>
        </div>
        <nav class="flex-1 px-4 py-8 space-y-2">
            <p class="px-4 text-xs font-bold text-muted uppercase tracking-widest mb-4">Menu Principal</p>
            <a href="<?= site_url('admin') ?>" class="flex items-center gap-3 px-4 py-3.5 text-muted hover:bg-cream rounded-xl transition-all font-medium group">📊 Tableau de bord</a>
            <a href="<?= site_url('admin/categories') ?>" class="flex items-center gap-3 px-4 py-3.5 text-muted hover:bg-cream rounded-xl transition-all font-medium group">🏷️ Catégories</a>
            <a href="<?= site_url('admin/produits') ?>" class="flex items-center gap-3 px-4 py-3.5 text-muted hover:bg-cream rounded-xl transition-all font-medium group">📦 Produits</a>
            <a href="<?= site_url('admin/utilisateurs') ?>" class="flex items-center gap-3 px-4 py-3.5 text-muted hover:bg-cream rounded-xl transition-all font-medium group">👥 Utilisateurs</a>
            <a href="<?= site_url('admin/commandes') ?>" class="flex items-center gap-3 px-4 py-3.5 bg-primary text-white font-medium rounded-xl shadow-lg shadow-primary/20 transition-all transform hover:scale-[1.02]">🛍️ Commandes</a>
        </nav>
        <div class="p-6 border-t border-border">
            <a href="<?= site_url('logout') ?>" class="flex items-center justify-center gap-2 w-full py-3.5 text-red-600 bg-red-50 hover:bg-red-100 rounded-xl transition-all font-bold text-sm">Déconnexion</a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-cream relative">
        
        <header class="h-24 px-8 flex justify-between items-center bg-white/80 backdrop-blur-md border-b border-border sticky top-0 z-20">
            <div>
                <h1 class="font-serif text-3xl font-bold text-primary italic">Historique Commandes</h1>
                <p class="text-muted text-sm font-medium">Vue d'ensemble des transactions</p>
            </div>
            <div class="flex items-center gap-6">
                <div class="text-right border-r border-border pr-6">
                    <p class="text-[10px] uppercase font-bold text-muted tracking-widest">Somme Totale encaissée</p>
                    <p class="font-serif text-2xl font-bold text-accent"><?= number_format($montantGlobal, 2, ',', ' ') ?> €</p>
                </div>
                <a href="<?= site_url('admin') ?>" class="text-xs font-bold text-muted hover:text-primary transition uppercase border border-border px-4 py-2 rounded-full bg-white shadow-sm">← Retour</a>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8 lg:p-12">
            
            <div class="bg-white rounded-2xl shadow-sm border border-border overflow-hidden">
                <div class="px-8 py-6 border-b border-border bg-gray-50/30 flex justify-between items-center">
                    <h2 class="font-serif font-bold text-xl text-primary">Toutes les transactions</h2>
                    <span class="bg-primary text-white text-[10px] px-3 py-1 rounded-full uppercase font-bold tracking-tighter shadow-md">Base : <?= $pager->getTotal() ?> commandes</span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-white text-[10px] uppercase text-muted font-bold border-b border-border">
                            <tr>
                                <th class="px-8 py-4">Référence</th>
                                <th class="px-8 py-4">Client</th>
                                <th class="px-8 py-4 text-right">Montant</th>
                                <th class="px-8 py-4 text-right">Date & Heure</th>
                                <th class="px-8 py-4 text-center">Fiche</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            <?php foreach($commandes as $cmd): ?>
                            <tr class="hover:bg-cream transition-colors group">
                                <td class="px-8 py-5">
                                    <span class="font-mono text-xs font-bold text-accent px-2 py-1 bg-orange-50 border border-orange-100 rounded">#<?= esc($cmd->reference) ?></span>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center font-bold text-xs text-gray-500 border border-gray-200">
                                            <?= strtoupper(substr($cmd->nom, 0, 1)) ?>
                                        </div>
                                        <span class="text-sm font-bold text-primary italic font-serif"><?= esc($cmd->prenom) ?> <?= esc($cmd->nom) ?></span>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-right font-serif font-bold text-xl text-primary tracking-tighter">
                                    <?= number_format($cmd->total_ttc, 2, ',', ' ') ?> €
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <span class="text-[10px] font-bold bg-gray-50 px-3 py-1.5 rounded border border-border text-muted uppercase tracking-tighter">
                                        <?= date('d/m/Y à H:i', strtotime($cmd->date_commande)) ?>
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <a href="<?= site_url('admin/commandes/detail/' . $cmd->id_commande) ?>" 
                                       class="text-[10px] font-bold uppercase tracking-widest bg-white border border-border px-3 py-1.5 rounded hover:bg-primary hover:text-white transition shadow-sm">
                                       Détails
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="px-8 py-8 bg-gray-50 border-t border-border flex flex-col items-center gap-4">
                    <div class="text-[10px] text-muted font-bold uppercase tracking-widest">
                        Page <?= $pager->getCurrentPage() ?> sur <?= $pager->getPageCount() ?>
                    </div>
                    <?= $pager->links('default', 'tailwind') ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>