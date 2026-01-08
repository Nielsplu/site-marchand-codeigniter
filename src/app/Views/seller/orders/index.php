<?= $this->extend('seller/layout/base') ?>

<?= $this->section('header') ?>
    <?php
    $statsHtml = '
        <div class="flex items-center gap-4 bg-white px-4 py-2 rounded-xl shadow-sm border border-border">
            <div class="text-right border-r border-border pr-4 mr-4">
                <span class="block text-xs font-bold text-muted uppercase">Commandes Totales</span>
                <span class="block text-xl font-bold text-primary">'. ($stats['count'] ?? 0) .'</span>
            </div>
            <div class="text-right">
                <span class="block text-xs font-bold text-muted uppercase">CA Global</span>
                <span class="block text-xl font-serif font-bold text-accent">'. number_format($stats['turnover'] ?? 0, 2) .' €</span>
            </div>
        </div>
    ';
    ?>
    <?= view('common/header', [
        'title'    => 'Mes Commandes',
        'subtitle' => 'Suivez les achats de vos produits et votre chiffre d\'affaires.',
        'action'   => $statsHtml,
        'theme'    => 'accent',
        'initial'  => 'S'
    ]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <div class="max-w-6xl mx-auto space-y-8">
        
        <?php if (empty($orders)): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-border p-12 text-center">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-muted">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-primary mb-2">Aucune commande</h3>
                <p class="text-muted">Vos produits n'ont pas encore trouvé preneur.</p>
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php foreach($orders as $orderData): 
                    $info = $orderData['info'];
                    $items = $orderData['items'];
                    $orderTotal = 0;
                    foreach($items as $item) $orderTotal += $item->unit_price * $item->quantity;
                ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-border overflow-hidden">
                        <!-- Order Header -->
                        <div class="bg-gray-50/50 p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-border">
                            <div class="flex items-center gap-4">
                                <span class="w-10 h-10 bg-white rounded-full flex items-center justify-center border border-border text-primary font-bold shadow-sm">
                                    #
                                </span>
                                <div>
                                    <h3 class="font-bold text-primary text-lg">Commande <?= esc($info->reference) ?></h3>
                                    <p class="text-sm text-muted">
                                        Du <?= date('d/m/Y à H:i', strtotime($info->order_date)) ?> • 
                                        Client: <span class="font-medium text-primary"><?= esc($info->customer_firstname . ' ' . $info->customer_lastname) ?></span>
                                    </p>
                                </div>
                            </div>
                            <div class="flex flex-col items-end">
                                <?php
                                    $statusLabels = [
                                        'PENDING'   => 'En attente',
                                        'PAID'      => 'Payée',
                                        'PREPARING' => 'En préparation',
                                        'SHIPPED'   => 'Expédiée',
                                        'DELIVERED' => 'Livrée',
                                        'CANCELLED' => 'Annulée',
                                        'REFUNDED'  => 'Remboursée'
                                    ];
                                    $statusColor = match($info->status) {
                                        'PAID', 'DELIVERED' => 'bg-green-100 text-green-700',
                                        'PENDING', 'PREPARING' => 'bg-amber-100 text-amber-700',
                                        'SHIPPED' => 'bg-blue-100 text-blue-700',
                                        'CANCELLED', 'REFUNDED' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-700'
                                    };
                                    $displayStatus = $statusLabels[$info->status] ?? $info->status;
                                ?>
                                <span class="<?= $statusColor ?> px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide">
                                    <?= esc($displayStatus) ?>
                                </span>
                                <span class="text-sm text-muted mt-1">Total vendeur: <span class="font-bold text-primary"><?= number_format($orderTotal, 2) ?> €</span></span>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="p-6">
                            <h4 class="text-xs font-bold text-muted uppercase tracking-widest mb-4">Produits vendus</h4>
                            <div class="space-y-4">
                                <?php foreach($items as $item): ?>
                                    <div class="flex items-center justify-between p-4 rounded-xl border border-border hover:border-accent/30 transition-colors bg-white">
                                        <div class="flex items-center gap-4">
                                            <div class="block">
                                                <p class="font-bold text-primary"><?= esc($item->title) ?></p>
                                                <p class="text-xs text-muted">Ref: <?= esc($item->alias ?? 'N/A') ?></p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-medium text-primary">Quantité: <?= $item->quantity ?></p>
                                            <p class="text-sm font-bold text-accent"><?= number_format($item->unit_price, 2) ?> € / unité</p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <!-- Delivery Info (Optional, only if relevant for seller shipping) -->
                        <div class="bg-cream p-4 text-sm text-muted flex items-center gap-2 border-t border-border">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Livraison: <?= esc($info->delivery_city) ?> (<?= esc($info->delivery_postal_code) ?>)
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="mt-8 flex justify-center">
                <?= $pager->links('default', 'tailwind') ?>
            </div>
        <?php endif; ?>
    </div>

<?= $this->endSection() ?>
