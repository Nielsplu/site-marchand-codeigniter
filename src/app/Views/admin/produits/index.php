<?= $this->extend('admin/layout/base') ?>

<?= $this->section('header') ?>
    <?= view('admin/partials/header', [
        'title'    => 'Modération Produits',
        'subtitle' => 'Validation et conformité du catalogue',
        'action'   => '<a href="'. site_url('/') .'" class="text-xs font-bold text-muted hover:text-primary transition uppercase tracking-wide mr-4">Retour au site</a>'
    ]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <?php if (!empty($produitsEnAttente) || $pager->getTotal('pending') > 0): ?>
    <div class="bg-white rounded-2xl shadow-md border-2 border-orange-100 overflow-hidden relative">
        <div class="bg-orange-50/50 px-8 py-4 border-b border-orange-100 flex items-center gap-3">
            <div class="relative flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-orange-500"></span>
            </div>
            <h3 class="font-serif font-bold text-lg text-orange-800">En attente (<?= $pager->getTotal('pending') ?? 0 ?>)</h3>
        </div>
        
        <div class="p-8 grid gap-6">
            <?php foreach ($produitsEnAttente as $prod): ?>
            <div class="flex flex-col xl:flex-row items-start gap-6 p-4 border border-border rounded-xl hover:shadow-lg transition-all bg-white group">
                
                <div class="w-24 h-24 flex-shrink-0 bg-gray-100 rounded-lg overflow-hidden border border-border relative group-hover:border-accent transition-colors cursor-pointer"
                     onclick='openModal(<?= json_encode($prod, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                    <?php if(!empty($prod->image)): ?>
                        <img src="<?= base_url('uploads/produits/' . $prod->image) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-gray-300"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-all flex items-center justify-center">
                        <svg class="w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition-opacity drop-shadow-md" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                </div>

                <div class="flex-1 w-full pt-1">
                    <div class="flex justify-between items-start">
                        <h4 class="font-serif text-xl font-bold text-primary group-hover:text-accent transition-colors cursor-pointer" 
                            onclick='openModal(<?= json_encode($prod, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                            <?= esc($prod->titre) ?>
                        </h4>
                        <button onclick='openModal(<?= json_encode($prod, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' class="text-gray-400 hover:text-accent p-1" title="Voir détails">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                    <div class="flex flex-wrap gap-4 mt-2 text-sm text-muted">
                        <span class="flex items-center gap-1"> <strong class="text-primary"><?= esc($prod->nom_boutique) ?></strong></span>
                        <span class="flex items-center gap-1"> <strong class="text-accent"><?= number_format($prod->prix, 2) ?> €</strong></span>
                        <span class="flex items-center gap-1"> <?= date('d/m/Y', strtotime($prod->date_creation)) ?></span>
                    </div>
                    <p class="text-sm text-gray-500 mt-2 line-clamp-1 italic"><?= esc($prod->description_courte ?? '...') ?></p>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-2 w-full xl:w-auto mt-2 xl:mt-0">
                    <a href="<?= site_url('admin/produits/valider/' . $prod->id_produit) ?>" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-bold shadow-md hover:shadow-lg transition w-full sm:w-auto text-center text-sm">Approuver</a>
                    <form action="<?= site_url('admin/produits/refuser/' . $prod->id_produit) ?>" method="post" class="flex gap-2 w-full sm:w-auto">
                        <?= csrf_field() ?>
                        <input type="text" name="motif" class="flex-1 px-3 py-2 border border-border rounded-lg text-sm focus:ring-2 focus:ring-red-200 outline-none" placeholder="Motif...">
                        <button type="submit" class="bg-white text-red-600 border border-red-200 hover:bg-red-50 px-4 py-2 rounded-lg font-bold transition text-sm">Refuser</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="px-6 py-4 border-t border-orange-100 flex justify-center bg-orange-50/30">
            <?= $pager->links('pending', 'tailwind') ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl shadow-sm border border-border overflow-hidden flex flex-col">
        <div class="px-8 py-6 border-b border-border bg-gray-50/30 flex justify-between items-center">
            <h2 class="font-serif font-bold text-xl text-primary">Catalogue Global</h2>
            <span class="bg-gray-100 text-muted text-[10px] px-3 py-1 rounded-full uppercase font-bold tracking-tighter border border-border">
                Total : <?= $pager->getTotal('catalog') ?? 0 ?>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-white text-[10px] uppercase text-muted font-bold border-b border-border tracking-widest">
                    <tr>
                        <th class="px-8 py-5">Image</th>
                        <th class="px-8 py-5">Produit</th>
                        <th class="px-8 py-5">Vendeur</th>
                        <th class="px-8 py-5">Statut</th>
                        <th class="px-8 py-5 text-right">Prix</th>
                        <th class="px-8 py-5 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-sm">
                    <?php foreach ($tousLesProduits as $prod): ?>
                    <tr class="hover:bg-cream transition-colors">
                        <td class="px-8 py-4">
                            <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden border border-border cursor-pointer" 
                                 onclick='openModal(<?= json_encode($prod, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                <?php if(!empty($prod->image)): ?>
                                    <img src="<?= base_url('uploads/produits/' . $prod->image) ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center text-gray-300"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-8 py-5 font-bold text-primary">
                            <span class="cursor-pointer hover:text-accent transition" onclick='openModal(<?= json_encode($prod, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                <?= esc($prod->titre) ?>
                            </span>
                        </td>
                        <td class="px-8 py-5 text-muted"><?= esc($prod->nom_boutique) ?></td>
                        <td class="px-8 py-5">
                            <?php if($prod->statut_produit === 'VALIDE' || $prod->statut_produit === 'APPROUVE'): ?>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide bg-green-50 text-green-700 border border-green-100">En ligne</span>
                            <?php elseif($prod->statut_produit === 'REFUSE'): ?>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide bg-red-50 text-red-700 border border-red-100">Refusé</span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide bg-orange-50 text-orange-700 border border-orange-100">En attente</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-8 py-5 text-right font-mono font-bold text-primary"><?= number_format($prod->prix, 2) ?> €</td>
                        <td class="px-8 py-5 text-center">
                            <a href="<?= site_url('admin/produits/supprimer/' . $prod->id_produit) ?>" onclick="return confirm('Supprimer ?')" class="text-red-400 hover:text-red-600 font-bold">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="p-6 border-t border-border flex justify-center bg-gray-50/30">
            <?= $pager->links('catalog', 'tailwind') ?>
        </div>
    </div>

<?= $this->endSection() ?>

<?= $this->section('modals') ?>
    <div id="productModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-2xl border border-white/20">
                    
                    <div class="bg-gray-50 px-6 py-4 border-b border-border flex justify-between items-center">
                        <h3 class="font-serif text-xl font-bold text-primary">Détails du produit</h3>
                        <button onclick="closeModal()" class="text-gray-400 hover:text-red-500 transition"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                    </div>

                    <div class="px-6 py-6">
                        <div class="flex flex-col md:flex-row gap-6">
                            <div class="w-full md:w-1/2">
                                <div class="aspect-square bg-gray-100 rounded-xl overflow-hidden border border-border flex items-center justify-center">
                                    <img id="modal-img" src="" alt="Produit" class="w-full h-full object-cover hidden">
                                    <span id="modal-no-img" class="text-gray-400 text-sm hidden">Pas d'image</span>
                                </div>
                            </div>
                            <div class="w-full md:w-1/2 space-y-4">
                                <div><p class="text-xs font-bold text-muted uppercase tracking-widest">Titre</p><h4 id="modal-titre" class="font-serif text-2xl font-bold text-primary mt-1"></h4></div>
                                <div class="flex justify-between border-b border-border pb-4">
                                    <div><p class="text-xs font-bold text-muted uppercase tracking-widest">Prix</p><p id="modal-prix" class="text-xl font-bold text-accent font-mono"></p></div>
                                    <div class="text-right"><p class="text-xs font-bold text-muted uppercase tracking-widest">Stock</p><p id="modal-stock" class="text-xl font-bold text-primary"></p></div>
                                </div>
                                <div><p class="text-xs font-bold text-muted uppercase tracking-widest">Vendeur</p><p id="modal-vendeur" class="text-md font-medium"></p></div>
                                <div><p class="text-xs font-bold text-muted uppercase tracking-widest">Description</p><p id="modal-desc" class="text-sm text-gray-600 mt-1 italic h-32 overflow-y-auto custom-scrollbar"></p></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script>
        const modal = document.getElementById('productModal');
        const modalImg = document.getElementById('modal-img');
        const modalNoImg = document.getElementById('modal-no-img');

        function openModal(prod) {
            document.getElementById('modal-titre').textContent = prod.titre;
            document.getElementById('modal-prix').textContent = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(prod.prix);
            document.getElementById('modal-stock').textContent = prod.stock_disponible;
            document.getElementById('modal-vendeur').textContent = prod.nom_boutique;
            document.getElementById('modal-desc').textContent = prod.description_longue || prod.description_courte || 'Aucune description.';

            if (prod.image) {
                modalImg.src = '<?= base_url('uploads/produits/') ?>' + '/' + prod.image;
                modalImg.classList.remove('hidden');
                modalNoImg.classList.add('hidden');
            } else {
                modalImg.classList.add('hidden');
                modalNoImg.classList.remove('hidden');
            }
            modal.classList.remove('hidden');
        }

        function closeModal() {
            modal.classList.add('hidden');
        }
    </script>
<?= $this->endSection() ?>