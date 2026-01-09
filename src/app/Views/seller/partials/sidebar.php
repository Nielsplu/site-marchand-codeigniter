<?php
    $uri = service('uri');
    $segment = $uri->getTotalSegments() >= 2 ? $uri->getSegment(2) : ''; 
    $subSegment = $uri->getTotalSegments() >= 3 ? $uri->getSegment(3) : '';

    function getMenuClass($isActive) {
        if ($isActive) {
            return 'bg-primary text-white font-medium shadow-lg shadow-primary/20 transform scale-[1.02]';
        }
        return 'text-muted hover:bg-cream hover:text-accent font-medium';
    }
?>

<aside class="w-72 bg-white border-r border-border flex flex-col shadow-xl z-30 hidden lg:flex">
    <div class="h-24 flex items-center px-8 border-b border-border bg-white/50 backdrop-blur">
        <span class="font-serif text-2xl font-bold text-primary tracking-tight">
            <span class="text-accent">Seller</span>Market
        </span>
    </div>
    
    <nav class="flex-1 px-4 py-8 space-y-2">
        <p class="px-4 text-xs font-bold text-muted uppercase tracking-widest mb-4">Espace Vendeur</p>
        
        <a href="<?= site_url('seller/dashboard') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all <?= getMenuClass($segment === 'dashboard') ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            Tableau de bord
        </a>

        <a href="<?= site_url('seller/products') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all <?= getMenuClass($segment === 'products') ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            Mes Produits
        </a>

        <a href="<?= site_url('seller/shop') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all <?= getMenuClass($segment === 'shop') ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            Mon Magasin
        </a>

        <a href="<?= site_url('seller/orders') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all <?= getMenuClass($segment === 'orders') ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            Mes Commandes
        </a>
        
        <a href="<?= site_url('seller/reviews') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all <?= getMenuClass($segment === 'reviews') ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
            Avis Clients
        </a>
    </nav>
    
    <div class="p-6 border-t border-border">
        <a href="<?= site_url('auth/logout') ?>" class="flex items-center justify-center gap-2 w-full py-3.5 text-red-600 bg-red-50 hover:bg-red-100 rounded-xl transition-all font-bold text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            Déconnexion
        </a>
    </div>
</aside>
