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
        <aside class="hidden lg:block sticky top-24 max-h-[calc(100vh-150px)] overflow-y-auto pr-2">
            <h2 class="text-xl font-serif font-bold mb-4">Filtrer par</h2>

            <input type="hidden" name="active_section" id="active_section_input" value="<?= esc($activeSection ?? '') ?>">

            <!-- Catégories -->
            <div class="border-b border-border-light py-6">
                <?php $isCatOpen = ($activeSection == 'categories' || !empty($selectedCategories)); ?>
                <button type="button" class="w-full flex justify-between items-center mb-4 cursor-pointer focus:outline-none group" onclick="toggleFilter(this, 'categories')">
                    <span class="font-semibold text-[15px]">Catégories</span>
                    <span class="text-xs transition-transform duration-200" style="transform: rotate(<?= $isCatOpen ? '0deg' : '-90deg' ?>);">▼</span>
                </button>
                <div class="flex flex-col gap-3 <?= $isCatOpen ? '' : 'hidden' ?>">
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $category): ?>
                            <label class="flex items-center gap-3 text-sm cursor-pointer hover:text-accent transition-colors">
                                <input type="checkbox" name="cat[]" value="<?= esc($category->name) ?>" class="w-4 h-4 accent-primary" 
                                    <?= in_array($category->name, $selectedCategories ?? []) ? 'checked' : '' ?> onchange="setActiveSection('categories'); this.form.submit()"> <?= esc($category->name) ?>
                            </label>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-sm text-text-muted">Aucune catégorie disponible</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Matière -->
            <div class="border-b border-border-light py-6">
                <?php $isMatOpen = ($activeSection == 'materials' || !empty($selectedMaterials)); ?>
                <button type="button" class="w-full flex justify-between items-center mb-4 cursor-pointer focus:outline-none group" onclick="toggleFilter(this, 'materials')">
                    <span class="font-semibold text-[15px]">Matière</span>
                    <span class="text-xs transition-transform duration-200" style="transform: rotate(<?= $isMatOpen ? '0deg' : '-90deg' ?>);">▼</span>
                </button>
                <div class="flex flex-col gap-3 <?= $isMatOpen ? '' : 'hidden' ?>">
                    <?php if (!empty($materials)): ?>
                        <?php foreach ($materials as $material): ?>
                            <label class="flex items-center gap-3 text-sm cursor-pointer hover:text-accent transition-colors">
                                <input type="checkbox" name="mat[]" value="<?= esc($material->name) ?>" class="w-4 h-4 accent-primary" 
                                    <?= in_array($material->name, $selectedMaterials ?? []) ? 'checked' : '' ?> onchange="setActiveSection('materials'); this.form.submit()"> <?= esc($material->name) ?>
                            </label>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-sm text-text-muted">Aucune matière disponible</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Dimensions (Width & Length) -->
            <div class="border-b border-border-light py-6">
                <?php 
                   $isDimOpen = ($activeSection == 'dimensions' || 
                                (isset($selectedWidthMin) && $selectedWidthMin > ($dimMinBound ?? 0)) || 
                                (isset($selectedWidthMax) && $selectedWidthMax < ($dimMaxBound ?? 500)) ||
                                (isset($selectedLengthMin) && $selectedLengthMin > ($dimMinBound ?? 0)) || 
                                (isset($selectedLengthMax) && $selectedLengthMax < ($dimMaxBound ?? 500))); 
                ?>
                <button type="button" class="w-full flex justify-between items-center mb-4 cursor-pointer focus:outline-none group" onclick="toggleFilter(this, 'dimensions')">
                    <span class="font-semibold text-[15px]">Dimensions (cm)</span>
                    <span class="text-xs transition-transform duration-200" style="transform: rotate(<?= $isDimOpen ? '0deg' : '-90deg' ?>);">▼</span>
                </button>
                <div class="px-1 <?= $isDimOpen ? '' : 'hidden' ?>">
                    
                    <!-- Width Slider -->
                    <div class="mb-6">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-3">Largeur</label>
                        <div class="relative w-full h-10 mb-2">
                            <input type="range" name="width_min" id="width_min" min="<?= $dimMinBound ?? 0 ?>" max="<?= $dimMaxBound ?? 500 ?>" step="1" value="<?= $selectedWidthMin ?? 0 ?>" 
                                   class="absolute pointer-events-none appearance-none z-20 h-2 w-full opacity-0 cursor-pointer" oninput="updateWidthInputs()">
                            <input type="range" name="width_max" id="width_max" min="<?= $dimMinBound ?? 0 ?>" max="<?= $dimMaxBound ?? 500 ?>" step="1" value="<?= $selectedWidthMax ?? 500 ?>" 
                                   class="absolute pointer-events-none appearance-none z-20 h-2 w-full opacity-0 cursor-pointer" oninput="updateWidthInputs()">
                            
                            <div class="relative z-10 h-2 w-full bg-gray-200 rounded-lg">
                                <div class="absolute z-10 top-0 bottom-0 bg-accent rounded-lg" id="width-slider-track" style="left: 0%; right: 0%;"></div>
                                <div class="absolute z-20 w-4 h-4 bg-white border-2 border-accent rounded-full -mt-1 -ml-2 cursor-pointer pointer-events-auto shadow-md hover:scale-110 transition-transform" id="width-thumb-min" onmousedown="startDrag(event, 'width', 'min')"></div>
                                <div class="absolute z-20 w-4 h-4 bg-white border-2 border-accent rounded-full -mt-1 -ml-2 cursor-pointer pointer-events-auto shadow-md hover:scale-110 transition-transform" id="width-thumb-max" onmousedown="startDrag(event, 'width', 'max')"></div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-2 text-sm">
                            <input type="number" id="input_width_min" value="<?= $selectedWidthMin ?? 0 ?>" min="<?= $dimMinBound ?? 0 ?>" max="<?= $dimMaxBound ?? 500 ?>"
                                   class="w-20 px-1 py-1 border border-border-light rounded text-center focus:outline-none focus:border-accent text-xs"
                                   onchange="updateWidthSlider(this.value, 'min')">
                            <span class="text-gray-400">-</span>
                            <input type="number" id="input_width_max" value="<?= $selectedWidthMax ?? 500 ?>" min="<?= $dimMinBound ?? 0 ?>" max="<?= $dimMaxBound ?? 500 ?>"
                                   class="w-20 px-1 py-1 border border-border-light rounded text-center focus:outline-none focus:border-accent text-xs"
                                   onchange="updateWidthSlider(this.value, 'max')">
                        </div>
                    </div>

                    <!-- Length Slider -->
                    <div class="mb-2">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-3">Longueur</label>
                        <div class="relative w-full h-10 mb-2">
                            <input type="range" name="length_min" id="length_min" min="<?= $dimMinBound ?? 0 ?>" max="<?= $dimMaxBound ?? 500 ?>" step="1" value="<?= $selectedLengthMin ?? 0 ?>" 
                                   class="absolute pointer-events-none appearance-none z-20 h-2 w-full opacity-0 cursor-pointer" oninput="updateLengthInputs()">
                            <input type="range" name="length_max" id="length_max" min="<?= $dimMinBound ?? 0 ?>" max="<?= $dimMaxBound ?? 500 ?>" step="1" value="<?= $selectedLengthMax ?? 500 ?>" 
                                   class="absolute pointer-events-none appearance-none z-20 h-2 w-full opacity-0 cursor-pointer" oninput="updateLengthInputs()">
                            
                            <div class="relative z-10 h-2 w-full bg-gray-200 rounded-lg">
                                <div class="absolute z-10 top-0 bottom-0 bg-accent rounded-lg" id="length-slider-track" style="left: 0%; right: 0%;"></div>
                                <div class="absolute z-20 w-4 h-4 bg-white border-2 border-accent rounded-full -mt-1 -ml-2 cursor-pointer pointer-events-auto shadow-md hover:scale-110 transition-transform" id="length-thumb-min" onmousedown="startDrag(event, 'length', 'min')"></div>
                                <div class="absolute z-20 w-4 h-4 bg-white border-2 border-accent rounded-full -mt-1 -ml-2 cursor-pointer pointer-events-auto shadow-md hover:scale-110 transition-transform" id="length-thumb-max" onmousedown="startDrag(event, 'length', 'max')"></div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-2 text-sm">
                            <input type="number" id="input_length_min" value="<?= $selectedLengthMin ?? 0 ?>" min="<?= $dimMinBound ?? 0 ?>" max="<?= $dimMaxBound ?? 500 ?>"
                                   class="w-20 px-1 py-1 border border-border-light rounded text-center focus:outline-none focus:border-accent text-xs"
                                   onchange="updateLengthSlider(this.value, 'min')">
                            <span class="text-gray-400">-</span>
                            <input type="number" id="input_length_max" value="<?= $selectedLengthMax ?? 500 ?>" min="<?= $dimMinBound ?? 0 ?>" max="<?= $dimMaxBound ?? 500 ?>"
                                   class="w-20 px-1 py-1 border border-border-light rounded text-center focus:outline-none focus:border-accent text-xs"
                                   onchange="updateLengthSlider(this.value, 'max')">
                        </div>
                    </div>

                    <?= view('Partials/welcomeButton', [
                        'tag' => 'button',
                        'type' => 'submit',
                        'label' => 'Appliquer',
                        'onclick' => "setActiveSection('dimensions')",
                        'padding' => 'py-2',
                        'customClass' => 'mt-4 w-full text-[10px] uppercase font-bold shadow-none hover:shadow-md'
                    ]) ?>
                </div>
            </div>

            <!-- Vendeurs -->
            <div class="border-b border-border-light py-6">
                <?php $isSellerOpen = ($activeSection == 'sellers' || !empty($selectedSellers)); ?>
                <button type="button" class="w-full flex justify-between items-center mb-4 cursor-pointer focus:outline-none group" onclick="toggleFilter(this, 'sellers')">
                    <span class="font-semibold text-[15px]">Vendeurs</span>
                    <span class="text-xs transition-transform duration-200" style="transform: rotate(<?= $isSellerOpen ? '0deg' : '-90deg' ?>);">▼</span>
                </button>
                <div class="flex flex-col gap-3 <?= $isSellerOpen ? '' : 'hidden' ?>">
                    <?php if (!empty($sellers)): ?>
                        <?php foreach ($sellers as $seller): ?>
                            <label class="flex items-center gap-3 text-sm cursor-pointer hover:text-accent transition-colors">
                                <input type="checkbox" name="seller[]" value="<?= esc($seller->name) ?>" class="w-4 h-4 accent-primary" 
                                    <?= in_array($seller->name, $selectedSellers ?? []) ? 'checked' : '' ?> onchange="setActiveSection('sellers'); this.form.submit()"> <?= esc($seller->name) ?>
                            </label>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-sm text-text-muted">Aucun vendeur disponible</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Prix -->
            <div class="py-6">
                <?php 
                   $isPriceOpen = ($activeSection == 'price' || (isset($selectedPriceMin) && $selectedPriceMin > 0) || (isset($selectedPriceMax) && $selectedPriceMax < 5000)); 
                ?>
                <button type="button" class="w-full flex justify-between items-center mb-4 cursor-pointer focus:outline-none group" onclick="toggleFilter(this, 'price')">
                    <span class="font-semibold text-[15px]">Budget</span>
                    <span class="text-xs transition-transform duration-200" style="transform: rotate(<?= $isPriceOpen ? '0deg' : '-90deg' ?>);">▼</span>
                </button>
                <div class="px-1 <?= $isPriceOpen ? '' : 'hidden' ?>">
                    <div class="relative w-full h-10 mb-4">
                        <input type="range" name="price_min" id="price_min" min="0" max="5000" step="1" value="<?= $selectedPriceMin ?>" 
                               class="absolute pointer-events-none appearance-none z-20 h-2 w-full opacity-0 cursor-pointer" oninput="updatePriceInputs()">
                        <input type="range" name="price_max" id="price_max" min="0" max="5000" step="1" value="<?= $selectedPriceMax ?>" 
                               class="absolute pointer-events-none appearance-none z-20 h-2 w-full opacity-0 cursor-pointer" oninput="updatePriceInputs()">
                        
                        <div class="relative z-10 h-2 w-full bg-gray-200 rounded-lg">
                            <div class="absolute z-10 top-0 bottom-0 bg-accent rounded-lg" id="slider-track" style="left: 0%; right: 0%;"></div>
                            <div class="absolute z-20 w-4 h-4 bg-white border-2 border-accent rounded-full -mt-1 -ml-2 cursor-pointer pointer-events-auto shadow-md hover:scale-110 transition-transform" id="thumb-min" onmousedown="startDrag(event, 'price', 'min')"></div>
                            <div class="absolute z-20 w-4 h-4 bg-white border-2 border-accent rounded-full -mt-1 -ml-2 cursor-pointer pointer-events-auto shadow-md hover:scale-110 transition-transform" id="thumb-max" onmousedown="startDrag(event, 'price', 'max')"></div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 text-sm">
                        <div class="relative">
                            <span class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-400">€</span>
                            <input type="number" id="input_price_min" value="<?= $selectedPriceMin ?>" min="0" max="5000"
                                   class="w-24 pl-6 pr-2 py-1 border border-border-light rounded text-center focus:outline-none focus:border-accent"
                                   onchange="updatePriceSlider(this.value, 'min')">
                        </div>
                        <span class="text-gray-400">-</span>
                        <div class="relative">
                            <span class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-400">€</span>
                            <input type="number" id="input_price_max" value="<?= $selectedPriceMax ?>" min="0" max="5000"
                                   class="w-24 pl-6 pr-2 py-1 border border-border-light rounded text-center focus:outline-none focus:border-accent"
                                   onchange="updatePriceSlider(this.value, 'max')">
                        </div>
                    </div>
                    <?= view('Partials/welcomeButton', [
                        'tag' => 'button',
                        'type' => 'submit',
                        'label' => 'Appliquer',
                        'onclick' => "setActiveSection('price')",
                        'padding' => 'py-2',
                        'customClass' => 'mt-3 w-full text-[10px] uppercase font-bold shadow-none hover:shadow-md'
                    ]) ?>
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

                        <?= view('Partials/carpet_card_client', ['product' => $product]) ?>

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
        function toggleFilter(btn, sectionId) {
            const content = btn.nextElementSibling;
            const arrow = btn.querySelector('span:last-child');
            
            content.classList.toggle('hidden');
            
            if (content.classList.contains('hidden')) {
                arrow.style.transform = 'rotate(-90deg)';
            } else {
                arrow.style.transform = 'rotate(0deg)';
                setActiveSection(sectionId);
                // Initialize sliders if opening
                if (sectionId === 'price' && typeof updatePriceInputs === 'function') updatePriceInputs();
                if (sectionId === 'dimensions') {
                    if (typeof updateWidthInputs === 'function') updateWidthInputs();
                    if (typeof updateLengthInputs === 'function') updateLengthInputs();
                }
            }
        }

        function setActiveSection(id) {
            const input = document.getElementById('active_section_input');
            if(input) input.value = id;
        }

        /* --- Price Slider --- */
        const priceMinRange = document.getElementById('price_min');
        const priceMaxRange = document.getElementById('price_max');
        const priceMinInput = document.getElementById('input_price_min');
        const priceMaxInput = document.getElementById('input_price_max');
        const priceTrack = document.getElementById('slider-track');
        const priceThumbMin = document.getElementById('thumb-min');
        const priceThumbMax = document.getElementById('thumb-max');
        const priceMaxVal = 5000;

        function updatePriceInputs() {
            if(!priceMinRange) return;
            let min = parseInt(priceMinRange.value);
            let max = parseInt(priceMaxRange.value);

            if (min > max - 50) {
                const target = event ? event.target : null;
                if (target === priceMinRange) {
                    priceMinRange.value = max - 50;
                    min = max - 50;
                } else if (target === priceMaxRange) {
                    priceMaxRange.value = min + 50;
                    max = min + 50;
                }
            }

            const percentMin = (min / priceMaxVal) * 100;
            const percentMax = (max / priceMaxVal) * 100;

            if(priceTrack) {
                priceTrack.style.left = percentMin + "%";
                priceTrack.style.right = (100 - percentMax) + "%";
            }
            if(priceThumbMin) priceThumbMin.style.left = percentMin + "%";
            if(priceThumbMax) priceThumbMax.style.left = percentMax + "%";
            if(priceMinInput) priceMinInput.value = min;
            if(priceMaxInput) priceMaxInput.value = max;
        }

        function updatePriceSlider(val, type) {
            val = parseInt(val);
            if (val < 0) val = 0;
            if (val > priceMaxVal) val = priceMaxVal;

            if (type === 'min') {
                if (val > parseInt(priceMaxRange.value) - 50) val = parseInt(priceMaxRange.value) - 50;
                priceMinRange.value = val;
            } else {
                if (val < parseInt(priceMinRange.value) + 50) val = parseInt(priceMinRange.value) + 50;
                priceMaxRange.value = val;
            }
            updatePriceInputs();
        }

        /* --- Width Slider (Dimensions) --- */
        const widthMinRange = document.getElementById('width_min');
        const widthMaxRange = document.getElementById('width_max');
        const widthMinInput = document.getElementById('input_width_min');
        const widthMaxInput = document.getElementById('input_width_max');
        const widthTrack = document.getElementById('width-slider-track');
        const widthThumbMin = document.getElementById('width-thumb-min');
        const widthThumbMax = document.getElementById('width-thumb-max');
        
        const widthMaxLimit = widthMaxRange ? parseInt(widthMaxRange.getAttribute('max')) : 500;
        const widthMinLimit = widthMinRange ? parseInt(widthMinRange.getAttribute('min')) : 0;

        function updateWidthInputs() {
            if(!widthMinRange) return;
            let min = parseInt(widthMinRange.value);
            let max = parseInt(widthMaxRange.value);

            if (min > max - 10) {
                const target = event ? event.target : null;
                if (target === widthMinRange) {
                    widthMinRange.value = max - 10;
                    min = max - 10;
                } else if (target === widthMaxRange) {
                    widthMaxRange.value = min + 10;
                    max = min + 10;
                }
            }

            const range = widthMaxLimit - widthMinLimit;
            const percentMin = ((min - widthMinLimit) / range) * 100;
            const percentMax = ((max - widthMinLimit) / range) * 100;

            if(widthTrack) {
                widthTrack.style.left = percentMin + "%";
                widthTrack.style.right = (100 - percentMax) + "%";
            }
            if(widthThumbMin) widthThumbMin.style.left = percentMin + "%";
            if(widthThumbMax) widthThumbMax.style.left = percentMax + "%";
            if(widthMinInput) widthMinInput.value = min;
            if(widthMaxInput) widthMaxInput.value = max;
        }

        function updateWidthSlider(val, type) {
            val = parseInt(val);
            if (val < widthMinLimit) val = widthMinLimit;
            if (val > widthMaxLimit) val = widthMaxLimit;

            if (type === 'min') {
                if (val > parseInt(widthMaxRange.value) - 10) val = parseInt(widthMaxRange.value) - 10;
                widthMinRange.value = val;
            } else {
                if (val < parseInt(widthMinRange.value) + 10) val = parseInt(widthMinRange.value) + 10;
                widthMaxRange.value = val;
            }
            updateWidthInputs();
        }

        /* --- Length Slider (Dimensions) --- */
        const lengthMinRange = document.getElementById('length_min');
        const lengthMaxRange = document.getElementById('length_max');
        const lengthMinInput = document.getElementById('input_length_min');
        const lengthMaxInput = document.getElementById('input_length_max');
        const lengthTrack = document.getElementById('length-slider-track');
        const lengthThumbMin = document.getElementById('length-thumb-min');
        const lengthThumbMax = document.getElementById('length-thumb-max');
        
        const lengthMaxLimit = lengthMaxRange ? parseInt(lengthMaxRange.getAttribute('max')) : 500;
        const lengthMinLimit = lengthMinRange ? parseInt(lengthMinRange.getAttribute('min')) : 0;

        function updateLengthInputs() {
            if(!lengthMinRange) return;
            let min = parseInt(lengthMinRange.value);
            let max = parseInt(lengthMaxRange.value);

            if (min > max - 10) {
                const target = event ? event.target : null;
                if (target === lengthMinRange) {
                    lengthMinRange.value = max - 10;
                    min = max - 10;
                } else if (target === lengthMaxRange) {
                    lengthMaxRange.value = min + 10;
                    max = min + 10;
                }
            }

            const range = lengthMaxLimit - lengthMinLimit;
            const percentMin = ((min - lengthMinLimit) / range) * 100;
            const percentMax = ((max - lengthMinLimit) / range) * 100;

            if(lengthTrack) {
                lengthTrack.style.left = percentMin + "%";
                lengthTrack.style.right = (100 - percentMax) + "%";
            }
            if(lengthThumbMin) lengthThumbMin.style.left = percentMin + "%";
            if(lengthThumbMax) lengthThumbMax.style.left = percentMax + "%";
            if(lengthMinInput) lengthMinInput.value = min;
            if(lengthMaxInput) lengthMaxInput.value = max;
        }

        function updateLengthSlider(val, type) {
            val = parseInt(val);
            if (val < lengthMinLimit) val = lengthMinLimit;
            if (val > lengthMaxLimit) val = lengthMaxLimit;

            if (type === 'min') {
                if (val > parseInt(lengthMaxRange.value) - 10) val = parseInt(lengthMaxRange.value) - 10;
                lengthMinRange.value = val;
            } else {
                if (val < parseInt(lengthMinRange.value) + 10) val = parseInt(lengthMinRange.value) + 10;
                lengthMaxRange.value = val;
            }
            updateLengthInputs();
        }

        /* --- Generic Drag --- */
        let activeType = null;
        let activeLimitType = null;

        function startDrag(e, type, limitType) {
            e.preventDefault();
            activeType = type;
            activeLimitType = limitType;
            document.addEventListener('mousemove', onDrag);
            document.addEventListener('mouseup', stopDrag);
        }

        function onDrag(e) {
            if (!activeType) return;
            
            let track, maxVal, minVal, updateFunc, step;
            
            if (activeType === 'price') {
                track = priceTrack;
                maxVal = priceMaxVal;
                minVal = 0;
                step = 50;
                updateFunc = updatePriceSlider;
            } else if (activeType === 'width') {
                track = widthTrack;
                maxVal = widthMaxLimit;
                minVal = widthMinLimit;
                step = 10;
                updateFunc = updateWidthSlider;
            } else if (activeType === 'length') {
                track = lengthTrack;
                maxVal = lengthMaxLimit;
                minVal = lengthMinLimit;
                step = 10;
                updateFunc = updateLengthSlider;
            }

            const sliderRect = track.parentElement.getBoundingClientRect();
            let percent = (e.clientX - sliderRect.left) / sliderRect.width * 100;
            
            if (percent < 0) percent = 0;
            if (percent > 100) percent = 100;
            
            const range = maxVal - minVal;
            const rawVal = minVal + (percent * range / 100);
            
            const val = Math.round(rawVal / step) * step;

            updateFunc(val, activeLimitType); 
        }

        function stopDrag() {
            activeType = null;
            document.removeEventListener('mousemove', onDrag);
            document.removeEventListener('mouseup', stopDrag);
        }

        document.addEventListener('DOMContentLoaded', () => {
             if(typeof updatePriceInputs === 'function') updatePriceInputs();
             if(typeof updateWidthInputs === 'function') updateWidthInputs();
             if(typeof updateLengthInputs === 'function') updateLengthInputs();
        });
    </script>
</body>

</html>