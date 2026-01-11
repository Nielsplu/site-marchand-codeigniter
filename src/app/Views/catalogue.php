<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>TapisMarket - Catalogue</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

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
                    borderRadius: {
                        'xl': '16px',
                        '2xl': '24px'
                    }
                }
            }
        }
    </script>

</head>

<body class="font-sans text-[#333] bg-white">

    <!-- Header -->
    <header class="sticky top-0 z-50 bg-white border-b border-border-light px-[5%] py-4 flex justify-between items-center">
        <div class="flex items-center">
            <a href="<?= base_url('/') ?>" class="font-serif text-2xl font-bold text-primary">
                TapisMarket
            </a>
        </div>

        <nav class="hidden md:block">
            <ul class="flex gap-8 list-none">
                <li><a href="<?= base_url('/') ?>" class="font-medium hover:text-accent transition-colors">Accueil</a></li>
                <li><a href="<?= base_url('catalog') ?>" class="font-medium text-accent border-b-2 border-accent">Catalogue</a></li>
                <li><a href="#" class="font-medium hover:text-accent transition-colors">Mon Compte</a></li>
            </ul>
        </nav>

        <div class="flex items-center gap-6">
            <a href="#" class="relative" aria-label="Panier">
                <img src="https://cdn-icons-png.flaticon.com/512/3144/3144456.png" class="w-6" alt="Panier" />
                <span class="absolute -top-2 -right-2 bg-accent text-white text-[10px] px-1.5 py-0.5 rounded-full font-bold">0</span>
            </a>
            <a href="<?= base_url('connexion') ?>" class="bg-primary text-white px-5 py-2.5 rounded text-sm font-semibold hover:bg-opacity-90 transition-all">
                Connexion
            </a>
        </div>
    </header>

    <!-- Main Content Layout -->
    <form action="<?= base_url('catalog') ?>" method="get" class="max-w-[1600px] mx-auto px-[5%] py-8 grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-10">

        <!-- Sidebar Filtres -->
        <aside class="hidden lg:block sticky top-24 h-fit">
            <h2 class="text-xl font-serif font-bold mb-4">Filtrer par</h2>

            <!-- Catégories -->
            <div class="border-b border-border-light py-6">
                <button type="button" class="w-full flex justify-between items-center mb-4 cursor-pointer focus:outline-none group" onclick="toggleFilter(this)">
                    <span class="font-semibold text-[15px]">Catégories</span>
                    <span class="text-xs transition-transform duration-200">▼</span>
                </button>
                <div class="flex flex-col gap-3">
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $category): ?>
                            <label class="flex items-center gap-3 text-sm cursor-pointer hover:text-accent transition-colors">
                                <input type="checkbox" name="cat[]" value="<?= esc($category->name) ?>" class="w-4 h-4 accent-primary" 
                                    <?= in_array($category->name, $selectedCategories ?? []) ? 'checked' : '' ?> onchange="this.form.submit()"> <?= esc($category->name) ?>
                            </label>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-sm text-text-muted">Aucune catégorie disponible</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Matière -->
            <div class="border-b border-border-light py-6">
                <button type="button" class="w-full flex justify-between items-center mb-4 cursor-pointer focus:outline-none group" onclick="toggleFilter(this)">
                    <span class="font-semibold text-[15px]">Matière</span>
                    <span class="text-xs transition-transform duration-200">▼</span>
                </button>
                <div class="flex flex-col gap-3">
                    <?php if (!empty($materials)): ?>
                        <?php foreach ($materials as $material): ?>
                            <label class="flex items-center gap-3 text-sm cursor-pointer hover:text-accent transition-colors">
                                <input type="checkbox" name="mat[]" value="<?= esc($material->name) ?>" class="w-4 h-4 accent-primary" 
                                    <?= in_array($material->name, $selectedMaterials ?? []) ? 'checked' : '' ?> onchange="this.form.submit()"> <?= esc($material->name) ?>
                            </label>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-sm text-text-muted">Aucune matière disponible</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Prix -->
            <div class="py-6">
                <button type="button" class="w-full flex justify-between items-center mb-4 cursor-pointer focus:outline-none group" onclick="toggleFilter(this)">
                    <span class="font-semibold text-[15px]">Budget max</span>
                    <span class="text-xs transition-transform duration-200">▼</span>
                </button>
                <div class="px-1">
                    <input type="range" name="price_max" min="0" max="2000" step="50" value="<?= $selectedPriceMax ?? 2000 ?>" 
                           class="w-full accent-accent h-1.5 bg-gray-200 rounded-lg cursor-pointer" onchange="this.form.submit()">
                    <div class="flex justify-between text-[11px] text-text-muted mt-2 uppercase font-bold tracking-tighter">
                        <span>0 €</span>
                        <span>2000 € +</span>
                    </div>
                </div>
            </div>

            <button type="button" onclick="window.location.href='<?= base_url('catalog') ?>'" class="w-full bg-gray-100 text-primary py-3 rounded text-xs font-bold uppercase tracking-widest hover:bg-border-light transition-colors">
                Réinitialiser
            </button>
        </aside>

        <!-- Product Listing Area -->
        <section>
            <!-- Search Bar -->
            <div class="mb-8">
                <div class="relative max-w-xl">
                    <input type="text" name="search" value="<?= esc($searchTerm ?? '') ?>" 
                           placeholder="Rechercher un modèle, une matière..." 
                           class="w-full border border-border-light rounded-full pl-5 pr-12 py-3 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-all shadow-sm">
                    <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted hover:text-accent transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Results Top Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 pb-4 border-b border-border-light">
                <div>
                    <nav class="text-[11px] uppercase tracking-wider text-text-muted mb-2">
                        <a href="<?= base_url('/') ?>" class="hover:text-accent">Accueil</a> / <span class="text-primary font-bold">Catalogue</span>
                    </nav>
                    <h1 class="font-serif text-3xl md:text-4xl text-primary font-bold">
                        Tous nos tapis
                        <span class="font-sans text-sm font-normal text-text-muted ml-2">
                            (<?= // Use pager to get total, or just count products if pager not available for total count easily. 
                              // CodeIgniter Pager doesn't easily give total result count unless we passed it.
                              // But we can just use count($products) for current page or nothing.
                              // I'll stick to what was likely intended or count of current page.
                               !empty($products) ? count($products) : 0 
                             ?> modèles affichés)
                        </span>
                    </h1>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <span class="text-text-muted whitespace-nowrap">Trier par :</span>
                    <select name="sort" onchange="this.form.submit()" class="border border-border-light rounded px-3 py-2 bg-white focus:outline-none focus:border-accent cursor-pointer">
                        <option value="pertinence" <?= ($selectedSort ?? '') == 'pertinence' ? 'selected' : '' ?>>Pertinence</option>
                        <option value="prix_asc" <?= ($selectedSort ?? '') == 'prix_asc' ? 'selected' : '' ?>>Prix croissant</option>
                        <option value="prix_desc" <?= ($selectedSort ?? '') == 'prix_desc' ? 'selected' : '' ?>>Prix décroissant</option>
                        <option value="nouveautes" <?= ($selectedSort ?? '') == 'nouveautes' ? 'selected' : '' ?>>Nouveautés</option>
                    </select>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-x-6 gap-y-10">

                <?php if (!empty($products) && count($products) > 0): ?>
                    <?php foreach ($products as $product):
                        $id = $product->id ?? $product->id_product ?? null;
                    ?>

                        <article class="group flex flex-col h-full cursor-pointer">
                            <!-- Image Container -->
                            <div class="relative aspect-[4/5] bg-gray-100 overflow-hidden">
                                <a href="<?= base_url('product/' . $id) ?>" class="block h-full">
                                    <img src="<?= base_url('images/' . esc($product->image)) ?>"
                                        alt="<?= esc($product->title) ?>"
                                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1600166898405-da9535204843?q=80&w=400';">
                                </a>
                                <button class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-white text-primary px-6 py-2 rounded shadow-lg opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">
                                    Voir les détails
                                </button>
                            </div>

                            <!-- Details Container -->
                            <div class="pt-4 flex flex-col flex-grow px-1">
                                <span class="text-[10px] text-text-muted uppercase tracking-widest mb-1"><?= esc($product->category_name ?? 'TapisMarket Custom') ?></span>

                                <h3 class="font-semibold text-lg leading-tight mb-1 group-hover:text-accent transition-colors">
                                    <a href="<?= base_url('product/' . $id) ?>">
                                        <?= esc($product->title) ?>
                                    </a>
                                </h3>

                                <p class="text-sm text-text-muted mb-4 line-clamp-2">
                                    <?= esc($product->short_description) ?>
                                </p>

                                <div class="mt-auto flex justify-between items-center">
                                    <span class="text-xl font-bold"><?= esc($product->getFormattedPrice()) ?></span>
                                    <a href="<?= base_url('product/' . $id) ?>"
                                        class="border border-primary text-primary px-4 py-1.5 rounded text-[10px] font-bold uppercase hover:bg-primary hover:text-white transition-all">
                                        Découvrir
                                    </a>
                                </div>
                            </div>
                        </article>

                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-full py-20 text-center">
                        <p class="text-text-muted italic text-lg font-serif">Aucun tapis ne correspond à votre recherche actuelle.</p>
                        <a href="<?= base_url('catalog') ?>" class="inline-block mt-4 text-accent font-bold border-b border-accent pb-1">Voir tout le catalogue</a>
                    </div>
                <?php endif; ?>

            </div>

            <div class="p-6 border-t border-border flex justify-center bg-gray-50/30">
                <?= $pager->links('default', 'tailwind') ?>
            </div>

        </section>
    </form>

    <!-- Footer -->
    <footer class="bg-primary text-white pt-20 pb-10 mt-20">
        <div class="max-w-[1600px] mx-auto px-[5%] grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            <div class="col-span-1 md:col-span-2 lg:col-span-1">
                <h3 class="font-serif text-2xl font-bold mb-6">TapisMarket</h3>
                <p class="text-gray-400 text-sm max-w-sm leading-relaxed">
                    Votre marketplace de confiance pour découvrir et acheter des tapis d’exception.
                </p>
            </div>
            <div>
                <h4 class="font-bold text-[10px] uppercase tracking-[0.2em] text-gray-500 mb-6">Liens Rapides</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="#" class="hover:text-accent transition-colors">Catalogue Complet</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors">Tapis sur Mesure</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors">Promotions</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-[10px] uppercase tracking-[0.2em] text-gray-500 mb-6">Service Client</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="#" class="hover:text-accent transition-colors">Livraison & Retours</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors">Contactez-nous</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors">FAQ</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-[10px] uppercase tracking-[0.2em] text-gray-500 mb-6">Inscrivez-vous</h4>
                <form class="flex border-b border-gray-600 pb-2">
                    <input type="email" placeholder="Votre email" class="bg-transparent text-sm w-full outline-none">
                    <button type="submit" class="text-accent font-bold text-xs uppercase tracking-widest">OK</button>
                </form>
            </div>
        </div>
        <div class="max-w-[1600px] mx-auto px-[5%] border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center text-[10px] text-gray-500 uppercase tracking-widest">
            <p>© 2025 TapisMarket. Tous droits réservés.</p>
            <div class="flex gap-6 mt-4 md:mt-0">
                <a href="#" class="hover:text-white">Mentions Légales</a>
                <a href="#" class="hover:text-white">Confidentialité</a>
            </div>
        </div>
    </footer>

    <script>
        function toggleFilter(btn) {
            const content = btn.nextElementSibling;
            const arrow = btn.querySelector('span:last-child');
            
            content.classList.toggle('hidden');
            
            if (content.classList.contains('hidden')) {
                arrow.style.transform = 'rotate(-90deg)';
            } else {
                arrow.style.transform = 'rotate(0deg)';
            }
        }
    </script>
</body>

</html>