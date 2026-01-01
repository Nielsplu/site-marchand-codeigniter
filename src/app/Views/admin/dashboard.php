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
                    colors: { 
                        cream: '#fdfcf8', 
                        accent: '#b4690e', 
                        'accent-light': '#d98d2e', 
                        primary: '#111827', 
                        muted: '#64748b', 
                        border: '#e2e8f0' 
                    },
                    fontFamily: { 
                        sans: ['Onest', 'sans-serif'], 
                        serif: ['Playfair Display', 'serif'] 
                    },
                    borderRadius: { 'xl': '16px', '2xl': '24px' }
                }
            }
        }
    </script>
</head>
<body class="bg-cream text-primary font-sans antialiased h-screen flex overflow-hidden">

    <aside class="w-72 bg-white border-r border-border flex flex-col shadow-xl z-30 hidden lg:flex">
        <div class="h-24 flex items-center px-8 border-b border-border bg-white/50 backdrop-blur">
            <span class="font-serif text-2xl font-bold text-primary tracking-tight">
                <span class="text-accent">Admin</span>Market
            </span>
        </div>
        
        <nav class="flex-1 px-4 py-8 space-y-2">
            <p class="px-4 text-xs font-bold text-muted uppercase tracking-widest mb-4">Menu Principal</p>
            
            <a href="<?= site_url('admin') ?>" class="flex items-center gap-3 px-4 py-3.5 bg-primary text-white font-medium rounded-xl shadow-lg shadow-primary/20 transition-all transform hover:scale-[1.02]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6z"></path></svg>
                Tableau de bord
            </a>
            
            <a href="<?= site_url('admin/categories') ?>" class="flex items-center gap-3 px-4 py-3.5 text-muted hover:bg-cream hover:text-accent rounded-xl transition-all font-medium group">
                <svg class="w-5 h-5 group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                Catégories
            </a>
            
            <a href="<?= site_url('admin/produits') ?>" class="flex items-center gap-3 px-4 py-3.5 text-muted hover:bg-cream hover:text-accent rounded-xl transition-all font-medium group">
                <svg class="w-5 h-5 group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Produits
                <?php if($nbProduitsAttente > 0): ?>
                    <span class="ml-auto bg-orange-100 text-orange-700 py-0.5 px-2 rounded-full text-xs font-bold"><?= $nbProduitsAttente ?></span>
                <?php endif; ?>
            </a>
            
            <a href="<?= site_url('admin/utilisateurs') ?>" class="flex items-center gap-3 px-4 py-3.5 text-muted hover:bg-cream hover:text-accent rounded-xl transition-all font-medium group">
                <svg class="w-5 h-5 group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Utilisateurs
                <?php if($nbVendeursAttente > 0): ?>
                    <span class="ml-auto bg-orange-100 text-orange-700 py-0.5 px-2 rounded-full text-xs font-bold"><?= $nbVendeursAttente ?></span>
                <?php endif; ?>
            </a>
        </nav>
        
        <div class="p-6 border-t border-border">
            <a href="<?= site_url('logout') ?>" class="flex items-center justify-center gap-2 w-full py-3.5 text-red-600 bg-red-50 hover:bg-red-100 rounded-xl transition-all font-bold text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Déconnexion
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-cream relative">
        
        <header class="h-24 px-8 flex justify-between items-center bg-white/80 backdrop-blur-md border-b border-border sticky top-0 z-20">
            <div>
                <h1 class="font-serif text-3xl font-bold text-primary">Vue d'ensemble</h1>
                <p class="text-muted text-sm font-medium">Bienvenue sur votre espace d'administration</p>
            </div>
            <div class="flex items-center gap-4">
                <a href="<?= site_url('/') ?>" class="group flex items-center gap-2 px-5 py-2.5 bg-white border border-border rounded-full hover:border-accent hover:text-accent transition-all text-sm font-bold shadow-sm">
                    <span>Aller au site</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
                <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-serif font-bold text-lg">
                    A
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8 lg:p-12">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                
                <div class="bg-gradient-to-br from-primary to-gray-800 text-white p-6 rounded-2xl shadow-xl relative overflow-hidden group">
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-4 text-gray-300">
                            <div class="p-2 bg-white/10 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                            <span class="text-xs font-bold uppercase tracking-wider opacity-80">Chiffre d'Affaires</span>
                        </div>
                        <h3 class="font-serif text-3xl font-bold tracking-tight"><?= number_format($chiffreAffaires, 2, ',', ' ') ?> €</h3>
                        <p class="text-xs text-green-300 mt-2 font-medium flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            Total validé
                        </p>
                    </div>
                    <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-accent/20 rounded-full blur-2xl group-hover:bg-accent/30 transition-all duration-500"></div>
                </div>

                <?php $totalMod = $nbVendeursAttente + $nbProduitsAttente; ?>
                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-border relative overflow-hidden group hover:shadow-md transition-all">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="flex items-center gap-3 mb-4 text-muted">
                                <div class="p-2 bg-orange-50 text-orange-600 rounded-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider">À Modérer</span>
                            </div>
                            <h3 class="font-serif text-3xl font-bold text-primary group-hover:text-accent transition-colors"><?= $totalMod ?></h3>
                        </div>
                        
                        <?php if($totalMod > 0): ?>
                            <span class="flex h-3 w-3 relative">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-orange-500"></span>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="mt-4 space-y-1">
                        <div class="flex justify-between text-sm text-muted">
                            <span>Vendeurs</span>
                            <span class="font-bold <?= ($nbVendeursAttente > 0) ? 'text-accent' : 'text-primary' ?>">
                                <?= $nbVendeursAttente ?>
                            </span>
                        </div>
                        <div class="flex justify-between text-sm text-muted">
                            <span>Produits</span>
                            <span class="font-bold <?= ($nbProduitsAttente > 0) ? 'text-accent' : 'text-primary' ?>">
                                <?= $nbProduitsAttente ?>
                            </span>
                        </div>
                    </div>
                    
                    <?php if($totalMod > 0): ?>
                        <a href="<?= $lienModeration ?>" class="absolute inset-0 z-10" title="Accéder à la modération"></a>
                    <?php endif; ?>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-border hover:shadow-md transition-all">
                    <div class="flex items-center gap-3 mb-4 text-muted">
                        <div class="p-2 bg-blue-50 text-blue-600 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg></div>
                        <span class="text-xs font-bold uppercase tracking-wider">Commandes</span>
                    </div>
                    <h3 class="font-serif text-3xl font-bold text-primary"><?= $nbCommandes ?></h3>
                    <p class="text-sm text-muted mt-2">Commandes finalisées</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-border hover:shadow-md transition-all">
                    <div class="flex items-center gap-3 mb-4 text-muted">
                        <div class="p-2 bg-purple-50 text-purple-600 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></div>
                        <span class="text-xs font-bold uppercase tracking-wider">Utilisateurs</span>
                    </div>
                    <h3 class="font-serif text-3xl font-bold text-primary"><?= $nbUtilisateurs ?></h3>
                    <p class="text-sm text-muted mt-2">Membres inscrits</p>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
                
                <div class="bg-white rounded-2xl shadow-sm border border-border overflow-hidden flex flex-col h-full">
                    <div class="px-8 py-6 border-b border-border flex justify-between items-center bg-gray-50/30">
                        <h2 class="font-serif font-bold text-xl text-primary">Dernières Commandes</h2>
                        <a href="<?= site_url('admin/commandes') ?>" class="text-xs font-bold text-accent hover:text-primary uppercase tracking-wide transition font-sans">Tout voir →</a>                    </div>
                    <div class="flex-1 overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-white text-xs uppercase text-muted font-bold border-b border-border">
                                <tr>
                                    <th class="px-8 py-4">Référence</th>
                                    <th class="px-8 py-4">Client</th>
                                    <th class="px-8 py-4 text-right">Montant</th>
                                    <th class="px-8 py-4 text-right">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border">
                                <?php foreach($dernieresCommandes as $cmd): ?>
                                <tr class="hover:bg-cream transition-colors group">
                                    <td class="px-8 py-4">
                                        <div class="font-mono text-sm font-bold text-primary group-hover:text-accent transition-colors">
                                            <?= esc($cmd->reference) ?>
                                        </div>
                                    </td>
                                    <td class="px-8 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-500">
                                                <?= strtoupper(substr($cmd->prenom, 0, 1)) ?>
                                            </div>
                                            <div class="text-sm font-medium text-gray-700">
                                                <?= esc($cmd->prenom) ?> <span class="uppercase text-xs text-muted"><?= esc($cmd->nom) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-4 text-right">
                                        <span class="font-bold text-primary"><?= number_format($cmd->total_ttc, 2) ?> €</span>
                                    </td>
                                    <td class="px-8 py-4 text-right text-sm text-muted">
                                        <?= (!empty($cmd->date_commande) && $cmd->date_commande !== '-') ? date('d/m', strtotime($cmd->date_commande)) : '-' ?>
                                    </td> 
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-border overflow-hidden flex flex-col h-full">
                    <div class="px-8 py-6 border-b border-border flex justify-between items-center bg-gray-50/30">
                        <h2 class="font-serif font-bold text-xl text-primary">Nouveaux Membres</h2>
                        <a href="<?= site_url('admin/utilisateurs') ?>" class="text-xs font-bold text-accent hover:text-primary uppercase tracking-wide transition">Gérer</a>
                    </div>
                    <div class="flex-1 overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-white text-xs uppercase text-muted font-bold border-b border-border">
                                <tr>
                                    <th class="px-8 py-4">Utilisateur</th>
                                    <th class="px-8 py-4">Rôle</th>
                                    <th class="px-8 py-4 text-right">Inscription</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border">
                                <?php foreach($derniersInscrits as $user): ?>
                                <tr class="hover:bg-cream transition-colors">
                                    <td class="px-8 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center text-sm font-bold text-gray-600 shadow-sm">
                                                <?= strtoupper(substr($user->email, 0, 1)) ?>
                                            </div>
                                            <div class="text-sm font-medium text-primary">
                                                <?= esc($user->email) ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-4">
                                        <?php if($user->role === 'VENDEUR'): ?>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-purple-50 text-purple-700 border border-purple-100">
                                                Vendeur
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gray-50 text-gray-600 border border-gray-200">
                                                Client
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-8 py-4 text-right text-sm text-muted font-mono">
                                        <?= (!empty($user->date_inscription) && $user->date_inscription !== '-') ? date('d/m/Y', strtotime($user->date_inscription)) : '-' ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>

</body>
</html>