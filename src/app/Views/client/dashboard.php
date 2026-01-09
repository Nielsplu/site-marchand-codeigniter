<?= $this->extend('client/layout/base') ?>

<?= $this->section('header') ?>
    <?php
    $action = '<a href="'. site_url('/') .'" class="px-4 py-2 border border-border rounded-xl hover:bg-white transition text-sm font-bold flex items-center gap-2 bg-gray-50/50 text-gray-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Retour à la boutique
        </a>';
    ?>
    <?= view('common/header', [
        'title'    => 'Mon Tableau de Bord',
        'subtitle' => 'Bienvenue sur votre espace personnel, ' . esc($user->firstname ?? 'Client'),
        'action'   => $action,
        'theme'    => 'accent',
        'initial'  => substr($user->firstname ?? 'C', 0, 1),
        'stats'    => [
            'Total Commandes' => $totalOrders ?? 0,
            'Avis refusés' => count($rejectedReviews ?? [])
        ]
    ]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <!-- Total Orders -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-border">
            <div class="flex items-center gap-3 mb-2 text-muted">
                <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <span class="text-xs font-bold uppercase tracking-wider">Commandes</span>
            </div>
            <p class="text-3xl font-serif font-bold text-primary"><?= $totalOrders ?? 0 ?></p>
        </div>
        
        <!-- Profile Status (Example) -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-border">
            <div class="flex items-center gap-3 mb-2 text-muted">
                <div class="p-2 bg-purple-50 text-purple-600 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <span class="text-xs font-bold uppercase tracking-wider">Mon Compte</span>
            </div>
            <p class="text-sm text-gray-600 mt-2">Membre depuis le <?= date('d/m/Y', strtotime($user->created_at ?? 'now')) ?></p>
        </div>
    </div>


    <!-- Recent Orders -->
    <div class="bg-white rounded-2xl shadow-sm border border-border overflow-hidden">
        <div class="px-6 py-5 border-b border-border flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-lg text-primary">Commandes Récentes</h3>
            <a href="<?= site_url('client/orders') ?>" class="text-sm font-bold text-accent hover:text-accent-hover">Voir tout -></a>
        </div>
        
        <?php if (!empty($recentOrders)): ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-white text-xs uppercase text-muted font-bold border-b border-border">
                        <tr>
                            <th class="px-6 py-4">Commande</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Total</th>
                            <th class="px-6 py-4">Statut</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border text-sm">
                        <?php foreach ($recentOrders as $order): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-mono font-bold">#<?= $order->id ?></td>
                                <td class="px-6 py-4 text-gray-600"><?= date('d/m/Y', strtotime($order->created_at)) ?></td>
                                <td class="px-6 py-4 font-bold text-primary"><?= number_format($order->total_price, 2) ?> €</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-full text-xs font-bold 
                                        <?= $order->status === 'COMPLETED' ? 'bg-green-100 text-green-700' : 
                                           ($order->status === 'PENDING' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-700') ?>">
                                        <?= esc($order->status) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="<?= site_url('client/orders/' . $order->id) ?>" class="text-accent hover:underline font-medium">Détails</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="p-12 text-center text-muted">
                <p>Aucune commande récente.</p>
                <a href="<?= site_url('catalog') ?>" class="inline-block mt-4 px-6 py-2 bg-primary text-white rounded-xl hover:bg-gray-800 transition">Commencer mes achats</a>
            </div>
        <?php endif; ?>
    </div>

<?= $this->endSection() ?>
