<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>TapisMarket - <?= esc($product->title) ?></title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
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
            <a href="<?= base_url('/') ?>" class="font-serif text-2xl font-bold text-primary">TapisMarket</a>
        </div>
        <nav class="hidden md:block">
            <ul class="flex gap-8 list-none">
                <li><a href="<?= base_url('/') ?>" class="font-medium hover:text-accent transition-colors">Accueil</a></li>
                <li><a href="<?= base_url('catalog') ?>" class="font-medium hover:text-accent transition-colors">Catalogue</a></li>
                <li><a href="#" class="font-medium hover:text-accent transition-colors">Mon Compte</a></li>
            </ul>
        </nav>
        <div class="flex items-center gap-6">
            <a href="#" class="relative"><img src="https://cdn-icons-png.flaticon.com/512/3144/3144456.png" class="w-6" alt="Panier"><span class="absolute -top-2 -right-2 bg-accent text-white text-[10px] px-1.5 py-0.5 rounded-full font-bold">0</span></a>
            <a href="<?= base_url('connexion') ?>" class="bg-primary text-white px-5 py-2.5 rounded text-sm font-semibold hover:bg-opacity-90">Connexion</a>
        </div>
    </header>

    <main class="max-w-[1600px] mx-auto px-[5%] py-8">
        <!-- Breadcrumb -->
        <nav class="text-sm text-muted mb-8">
            <a href="<?= base_url('/') ?>" class="hover:text-accent">Accueil</a> / 
            <a href="<?= base_url('catalog') ?>" class="hover:text-accent">Catalogue</a> / 
            <span class="text-primary font-bold"><?= esc($product->title) ?></span>
        </nav>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-20">
            <!-- Gallery -->
            <div class="space-y-4">
                <div class="aspect-[4/5] bg-gray-100 rounded-xl overflow-hidden relative">
                     <?php if(!empty($photos) && isset($photos[0])): ?>
                        <img src="<?= base_url('images/' . esc($photos[0]->file_name)) ?>" alt="<?= esc($product->title) ?>" class="w-full h-full object-cover">
                     <?php else: ?>
                        <img src="https://images.unsplash.com/photo-1600166898405-da9535204843?q=80&w=400" alt="Default" class="w-full h-full object-cover">
                     <?php endif; ?>
                </div>
                <div class="grid grid-cols-4 gap-4">
                    <?php if(!empty($photos) && count($photos) > 1): ?>
                        <?php foreach($photos as $photo): ?>
                            <div class="aspect-square rounded-lg overflow-hidden cursor-pointer opacity-70 hover:opacity-100 border border-transparent hover:border-accent">
                                <img src="<?= base_url('images/' . esc($photo->file_name)) ?>" class="w-full h-full object-cover">
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Info -->
            <div>
                <span class="text-accent font-bold tracking-widest text-xs uppercase mb-2 block"><?= esc($product->category_name ?? 'Collection') ?></span>
                <h1 class="font-serif text-4xl md:text-5xl font-bold text-primary mb-4"><?= esc($product->title) ?></h1>
                
                <div class="flex items-center gap-4 mb-6">
                    <span class="text-3xl font-bold text-primary"><?= $product->getFormattedPrice() ?></span>
                    <?php if($product->stock_available > 0): ?>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold uppercase">En stock</span>
                    <?php else: ?>
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold uppercase">Rupture</span>
                    <?php endif; ?>
                </div>

                <div class="prose prose-sm text-muted mb-8">
                    <p><?= nl2br(esc((string)$product->short_description)) ?></p>
                </div>

                <!-- Add to Cart -->
                <div class="flex gap-4 mb-8 border-b border-border-light pb-8">
                    <div class="w-24 border border-border rounded flex items-center justify-between px-3">
                         <button class="text-muted hover:text-primary">-</button>
                         <span class="font-bold">1</span>
                         <button class="text-muted hover:text-primary">+</button>
                    </div>
                    <button class="flex-1 bg-primary text-white py-3.5 rounded font-bold uppercase tracking-widest hover:bg-accent transition-colors">
                        Ajouter au panier
                    </button>
                </div>

                <!-- Meta -->
                <div class="space-y-4 text-sm">
                    <div class="flex border-b border-dashed border-gray-200 pb-2">
                        <span class="w-32 text-muted">Vendeur</span>
                        <span class="font-medium"><?= esc($product->shop_name ?? 'TapisMarket') ?></span>
                    </div>
                    <div class="flex border-b border-dashed border-gray-200 pb-2">
                        <span class="w-32 text-muted">Matière</span>
                        <span class="font-medium"><?= esc($product->material) ?></span>
                    </div>
                    <div class="flex border-b border-dashed border-gray-200 pb-2">
                        <span class="w-32 text-muted">Dimensions</span>
                        <span class="font-medium"><?= esc($product->dimensions) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details Tabs -->
        <div class="mb-20">
            <div class="border-b border-border-light flex gap-8 mb-8">
                <button class="pb-4 border-b-2 border-primary font-bold text-primary">Description</button>
                <button class="pb-4 border-b-2 border-transparent text-muted hover:text-primary">Livraison</button>
            </div>
            <div class="max-w-3xl prose text-muted">
                <h3 class="font-serif text-xl font-bold text-primary mb-4">À propos de ce tapis</h3>
                <p><?= nl2br(esc((string)($product->long_description ?? $product->short_description))) ?></p>
            </div>
        </div>

        <!-- Similar Products -->
        <?php if(!empty($similarProducts)): ?>
        <section>
            <h2 class="font-serif text-3xl font-bold text-primary mb-8">Vous aimerez aussi</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                 <?php foreach($similarProducts as $simProduct): ?>
                    <article class="group cursor-pointer">
                        <div class="aspect-[4/5] bg-gray-100 rounded-lg overflow-hidden mb-4 relative">
                            <a href="<?= base_url('product/' . $simProduct->id) ?>">
                                <img src="<?= base_url('images/' . esc($simProduct->image)) ?>" class="w-full h-full object-cover transition-transform group-hover:scale-105" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1600166898405-da9535204843?q=80&w=400';">
                            </a>
                        </div>
                        <h3 class="font-bold text-lg mb-1 group-hover:text-accent transition-colors">
                            <a href="<?= base_url('product/' . $simProduct->id) ?>"><?= esc($simProduct->title) ?></a>
                        </h3>
                        <span class="text-muted"><?= $simProduct->getFormattedPrice() ?></span>
                    </article>
                 <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

    </main>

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
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-[10px] uppercase tracking-[0.2em] text-gray-500 mb-6">Service Client</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="#" class="hover:text-accent transition-colors">Livraison & Retours</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors">Contactez-nous</a></li>
                </ul>
            </div>
        </div>
        <div class="max-w-[1600px] mx-auto px-[5%] border-t border-gray-800 pt-8 flexjustify-between items-center text-[10px] text-gray-500 uppercase tracking-widest">
            <p>© 2025 TapisMarket. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>
