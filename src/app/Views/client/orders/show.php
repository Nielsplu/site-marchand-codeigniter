<?= $this->extend('client/layout/base') ?>

<?= $this->section('header') ?>
    <?php
    $action = '<div class="flex items-center gap-2">
        <a href="'. site_url('client/orders') .'" class="text-sm text-muted hover:text-primary transition flex items-center gap-1 font-bold">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg> 
            Retour
        </a>
        <div class="h-6 w-px bg-border mx-2"></div>
        <a href="'. site_url('/') .'" class="px-4 py-2 border border-border rounded-xl hover:bg-white transition text-sm font-bold flex items-center gap-2 bg-gray-50/50 text-gray-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Retour boutique
        </a>
    </div>';
    ?>
    <?= view('common/header', [
        'title'    => 'Commande #' . $order->id,
        'subtitle' => 'Du ' . date('d/m/Y à H:i', strtotime($order->created_at)),
        'action'   => $action,
        'theme'    => 'accent',
        'initial'  => '#'
    ]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Order Items -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-border overflow-hidden">
                <div class="px-6 py-4 border-b border-border bg-gray-50/50">
                    <h3 class="font-bold text-lg text-primary">Articles</h3>
                </div>
                <div class="divide-y divide-border">
                    <?php foreach ($items as $item): ?>
                        <div class="p-6 flex items-center gap-6 group">
                            <!-- Image (Placeholder if needed) -->
                            <div class="w-20 h-20 bg-gray-100 rounded-lg border border-border flex items-center justify-center text-gray-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            
                            <div class="flex-1">
                                <h4 class="font-bold text-primary text-lg mb-1"><?= esc($item->product_name ?? 'Produit #' . $item->product_id) ?></h4>
                                <p class="text-sm text-muted">Quantité: <span class="font-mono font-bold text-primary"><?= $item->quantity ?></span></p>
                            </div>
                            
                            <div class="text-right">
                                <p class="font-bold text-lg text-primary"><?= number_format($item->unit_price * $item->quantity, 2) ?> €</p>
                                <p class="text-xs text-muted"><?= number_format($item->unit_price, 2) ?> € / unité</p>
                            </div>
                            
                            <?php if($order->status == 'COMPLETED'): ?>
                                <div>
                                    <a href="<?= site_url('client/reviews/create/' . $item->product_id) ?>" class="p-2 text-accent hover:bg-accent/10 rounded-lg transition" title="Laisser un avis">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-border p-6">
                <h3 class="font-bold text-lg text-primary mb-4 border-b border-border pb-2">Récapitulatif</h3>
                
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-muted">Sous-total</span>
                        <span class="font-bold"><?= number_format($order->total_price, 2) ?> €</span> <!-- Assuming shipping included or simple sum -->
                    </div>
                     <div class="flex justify-between">
                        <span class="text-muted">Livraison</span>
                        <span class="font-bold">Gratuit</span>
                    </div>
                </div>
                
                <div class="mt-6 pt-6 border-t border-border flex justify-between items-end">
                    <span class="font-bold text-lg text-primary">Total</span>
                    <span class="font-serif font-bold text-2xl text-accent"><?= number_format($order->total_price, 2) ?> €</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-border p-6">
                <h3 class="font-bold text-lg text-primary mb-4 border-b border-border pb-2">Livraison</h3>
                <div class="text-sm text-gray-600">
                    <p class="font-bold text-primary mb-1"><?= esc($user->firstname . ' ' . $user->lastname) ?></p>
                    <p><?= esc($order->shipping_address ?? 'Adresse principale') ?></p>
                    <!-- If stored differently in order history, adapt here -->
                </div>
            </div>
        </div>

    </div>

<?= $this->endSection() ?>
