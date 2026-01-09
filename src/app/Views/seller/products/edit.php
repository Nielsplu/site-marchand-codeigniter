<?= $this->extend('seller/layout/base') ?>

<?= $this->section('content') ?>

    <div class="max-w-4xl mx-auto space-y-8">
        
        <!-- Header Section -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="font-serif text-3xl font-bold text-primary">Gestion Produit</h1>
                <?php if(isset($currentSellerId)): ?>
                    <p class="text-xs text-muted font-mono mt-1">
                        Connecté en tant que vendeur #<?= esc($currentSellerId) ?>
                        <!-- Debug Switcher -->
                        <form action="<?= base_url('seller/products') ?>" method="GET" class="inline-block ml-2 flex items-center gap-1">
                           <input type="number" name="seller_id" placeholder="ID" class="w-16 h-6 text-xs border border-border rounded px-1" title="Simuler un autre vendeur" value="<?= esc($currentSellerId) ?>">
                           <button type="submit" class="bg-gray-200 hover:bg-gray-300 text-xs px-2 py-0.5 rounded text-gray-700 transition-colors">OK</button>
                        </form>
                    </p>
                <?php endif; ?>
                <p class="text-muted mt-2">
                    <?php if (isset($product)): ?>
                        Modification de <span class="font-bold"><?= esc($product->name) ?></span>
                    <?php else: ?>
                        Sélectionnez un produit à gérer
                    <?php endif; ?>
                </p>
            </div>
            
            <?php if (isset($product)): ?>
                <div class="hidden md:flex items-center gap-2">
                    <?php if(!empty($myProducts)): ?>
                        <div class="relative group">
                            <button class="flex items-center gap-2 text-sm text-muted hover:text-accent transition-colors px-3 py-1.5 rounded-lg hover:bg-white border border-transparent hover:border-border">
                                <span>Changer</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <!-- Dropdown -->
                            <div class="absolute right-0 top-full mt-2 w-64 bg-white rounded-xl shadow-lg border border-border p-2 hidden group-hover:block z-50">
                                <p class="px-3 py-2 text-xs font-bold text-muted uppercase tracking-wider">Vos Produits</p>
                                <div class="max-h-64 overflow-y-auto space-y-1">
                                    <?php foreach($myProducts as $p): ?>
                                        <a href="<?= base_url('seller/products/manage/' . $p->id) ?>" 
                                           class="block px-3 py-2 rounded-lg text-sm hover:bg-gray-50 <?= $p->id == $product->id ? 'text-accent font-bold bg-orange-50' : 'text-gray-700' ?>">
                                            <?= esc($p->name) ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?= base_url('seller/products/manage') ?>" class="text-sm text-muted hover:text-accent transition-colors">
                            Retour
                        </a>
                    <?php endif; ?>
                    
                    <div class="text-xs font-mono text-muted bg-white px-3 py-1 rounded-full border border-border shadow-sm">
                        #<?= esc($product->id) ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Feedback Messages -->
        <?php if (session()->getFlashdata('message')): ?>
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                <?= session()->getFlashdata('message') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error') || session()->getFlashdata('errors')): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                <div class="flex items-center gap-3 font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                    Une erreur est survenue
                </div>
                <div class="mt-2 text-sm pl-8">
                    <?= session()->getFlashdata('error') ?>
                    <?php if (session()->getFlashdata('errors')): ?>
                        <ul class="list-disc list-inside">
                            <?php foreach (session()->getFlashdata('errors') as $e): ?>
                                <li><?= esc($e) ?></li>
                            <?php endforeach ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- CASE 1: No product selected (Show Grid) -->
        <?php if (!isset($product) || empty($product)): ?>
            
            <div class="space-y-6">
                <h2 class="text-xl font-bold font-serif text-primary">Mes Produits</h2>
                
                <?php if (empty($myProducts)): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-border p-12 text-center max-w-lg mx-auto">
                         <div class="w-16 h-16 bg-gray-50 text-muted rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <p class="text-muted">Vous n'avez aucun produit pour le moment.</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach($myProducts as $p): ?>
                            <div class="group bg-white rounded-xl shadow-sm border border-border p-5 hover:shadow-md hover:border-accent transition-all flex flex-col justify-between h-full relative">
                                <div>
                                    <h3 class="font-bold text-lg text-primary group-hover:text-accent transition-colors mb-1"><?= esc($p->name) ?></h3>
                                    <p class="text-2xl font-bold text-primary mb-4"><?= number_format($p->price, 2) ?> €</p>
                                    <p class="text-sm text-muted line-clamp-2 mb-4"><?= esc($p->description) ?></p>
                                </div>
                                <div class="flex items-center justify-between mt-auto">
                                    <!-- Delete Button (High Z-Index) -->
                                    <form action="<?= base_url('seller/products/' . $p->id) ?>" method="POST" onsubmit="return confirm('Confirmer la suppression irréversible ?');" class="relative z-20">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-full transition-colors" title="Supprimer définitivement">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>

                                    <!-- Manage Link (Visual) -->
                                    <div class="flex items-center gap-2 text-sm font-medium text-accent">
                                        <span>Gérer</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                        </svg>
                                    </div>
                                </div>
                                
                                <!-- Main Card Click (Low Z-Index) -->
                                <a href="<?= base_url('seller/products/manage/' . $p->id) ?>" class="absolute inset-0 z-10" aria-label="Gérer <?= esc($p->name) ?>"></a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        
        <?php else: ?>
            <!-- CASE 2: Product Edit Form -->
            
            <form action="<?= base_url('seller/products/' . $product->id) ?>" method="POST" class="space-y-8">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">

                <!-- Toolbar -->
                <div class="flex flex-col md:flex-row justify-between md:items-center gap-4 border-b border-border pb-6">
                    <div>
                        <h2 class="font-serif text-2xl font-bold text-primary">Modifier le produit</h2>
                        <a href="<?= base_url('seller/products') ?>" class="text-sm text-muted hover:text-accent flex items-center gap-1 mt-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            Retour à la liste
                        </a>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="<?= base_url('seller/products/delete/' . $product->id) ?>" 
                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ? Cette action est irréversible.');"
                           class="px-4 py-2 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors border border-red-100 flex items-center justify-center">
                                Supprimer
                        </a>
                        <button type="submit" class="px-6 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-shadow shadow-sm flex items-center gap-2">
                             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                             Enregistrer
                        </button>
                    </div>
                </div>

                <div class="grid lg:grid-cols-3 gap-8">
                    
                    <!-- Left Column: Main Info -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Basic Info Card -->
                        <div class="bg-white rounded-2xl shadow-sm border border-border p-6 md:p-8 space-y-6">
                            <h3 class="font-bold text-lg text-primary border-b border-border pb-2">Informations Générales</h3>
                            
                            <!-- Title -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nom du produit</label>
                                <input type="text" name="title" value="<?= esc($product->title ?? $product->name) ?>" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2.5 px-3 bg-gray-50/50" required>
                                <p class="text-xs text-muted mt-1">Le nom tel qu'il apparaîtra sur la boutique.</p>
                            </div>

                            <div class="grid md:grid-cols-2 gap-6">
                                <!-- Price -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Prix (€)</label>
                                    <div class="relative">
                                        <input type="number" step="0.01" name="price" value="<?= esc($product->price) ?>" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2.5 pl-3 pr-8 bg-gray-50/50" required>
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-500">€</div>
                                    </div>
                                </div>
                                <!-- Stock -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock disponible</label>
                                    <input type="number" name="stock_available" value="<?= esc($product->stock_available ?? 0) ?>" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2.5 px-3 bg-gray-50/50" required min="0">
                                </div>
                            </div>

                            <!-- Category -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                                <select name="category_id" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2.5 px-3 bg-gray-50/50">
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?= $cat->id ?>" <?= ($cat->id == $product->category_id) ? 'selected' : '' ?>>
                                            <?= esc($cat->name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                         <!-- Description Card -->
                        <div class="bg-white rounded-2xl shadow-sm border border-border p-6 md:p-8 space-y-6">
                            <h3 class="font-bold text-lg text-primary border-b border-border pb-2">Description & Détails</h3>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Description courte (Accroche)</label>
                                <textarea name="short_description" rows="2" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2 px-3 bg-gray-50/50"><?= esc($product->short_description) ?></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Description complète</label>
                                <textarea name="long_description" rows="6" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2 px-3 bg-gray-50/50"><?= esc($product->long_description ?? $product->description) ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Specs & Media -->
                    <div class="space-y-6">
                         <!-- Specs Card -->
                        <div class="bg-white rounded-2xl shadow-sm border border-border p-6 md:p-8 space-y-6">
                            <h3 class="font-bold text-lg text-primary border-b border-border pb-2">Caractéristiques</h3>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Dimensions</label>
                                <input type="text" name="dimensions" value="<?= esc($product->dimensions) ?>" placeholder="Ex: 20x30x10 cm" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2.5 px-3 bg-gray-50/50">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Matériaux</label>
                                <input type="text" name="material" value="<?= esc($product->material) ?>" placeholder="Ex: Bois de chêne, Cuir" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2.5 px-3 bg-gray-50/50">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">État (Admin)</label>
                                <?php 
                                    $statusLabel = 'Refusé';
                                    if ($product->product_status == STATUS_PENDING) $statusLabel = 'En attente';
                                    elseif ($product->product_status == STATUS_APPROVED) $statusLabel = 'Validé';
                                ?>
<<<<<<< HEAD
                                <div class="flex flex-col gap-2">
                                    <input type="text" disabled value="<?= esc($statusLabel) ?>" class="w-full rounded-lg border border-gray-200 bg-gray-100 text-gray-500 text-sm py-2.5 px-3 cursor-not-allowed">
                                    
                                    <?php if ($product->product_status == STATUS_REFUSED && !empty($product->refusal_reason)): ?>
                                        <div class="bg-red-50 border border-red-200 rounded-lg p-3 text-sm text-red-700 animate-pulse">
                                            <span class="font-bold block mb-1">⚠️ Motif du refus :</span>
                                            <?= esc($product->refusal_reason) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
=======
                                <input type="text" disabled value="<?= esc($statusLabel) ?>" class="w-full rounded-lg border border-gray-200 bg-gray-100 text-gray-500 text-sm py-2.5 px-3 cursor-not-allowed">
>>>>>>> 14-creaton-vue-vendeur-gestion-de-l-uploads-des-images
                            </div>
                        </div>
                    </div>

                </div>
            </form>

            <div class="border-t border-border pt-8 mt-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-xl font-serif font-bold text-primary">Gestion des médias</h3>
                        <p class="text-sm text-muted">Ajoutez ou supprimez des photos de votre produit. (Max 5)</p>
                    </div>
                     <!-- Reset Gallery (Moved here) -->
                    <a href="<?= base_url('seller/products/reset-photos/' . $product->id) ?>" 
                        
                        class="text-xs text-amber-600 hover:text-amber-800 underline">
                        Tout supprimer
                    </a>
                </div>

            <div class="grid md:grid-cols-2 gap-8">
                
                <!-- Upload Zone -->
                <div class="bg-white rounded-2xl shadow-sm border border-border p-8 h-fit">
                    <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        Ajouter des photos (Max 5)
                    </h3>

                    <form action="<?= base_url('seller/products/upload-photos/' . $product->id) ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <?= csrf_field() ?>
                        <div class="relative border-2 border-dashed border-border rounded-xl p-8 hover:bg-gray-50 transition-colors text-center group cursor-pointer">
                            <input type="file" name="photos[]" id="fileInput" multiple accept="image/*" 
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                   onchange="document.getElementById('fileLabel').innerText = this.files.length + ' fichier(s) sélectionné(s)'">
                            
                            <div class="space-y-2 pointer-events-none">
                                <div class="mx-auto h-12 w-12 text-muted group-hover:text-accent transition-colors">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                                <p class="text-sm text-primary font-medium" id="fileLabel">Sélectionner ou glisser</p>
                                <p class="text-xs text-muted">PNG, JPG, WEBP (Max 2MB)</p>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-primary text-white px-6 py-2.5 rounded-lg hover:bg-gray-800 transition-colors font-medium shadow-sm flex items-center justify-center gap-2">
                            <span>Envoyer</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Gallery Grid -->
                <div>
                    <h3 class="text-lg font-semibold mb-4 mx-1 flex justify-between items-center">
                        Galerie actuelle
                        <span class="text-xs font-normal text-muted bg-gray-100 px-2 py-1 rounded"><?= count($photos) ?> / 5</span>
                    </h3>
                    
                    <?php if (empty($photos)): ?>
                        <div class="bg-gray-50 border border-dashed border-border rounded-xl p-12 text-center h-64 flex flex-col items-center justify-center text-muted">
                            <p>Aucune photo pour le moment.</p>
                        </div>
                    <?php else: ?>
                        <div class="grid grid-cols-2 gap-4">
                            <?php foreach ($photos as $index => $photo): ?>
                                <div class="group relative bg-white rounded-xl shadow-sm border border-border overflow-hidden aspect-square hover:shadow-md transition-shadow">
                                    
                                    <!-- Display Order Badge -->
                                    <div class="absolute top-2 left-2 z-10 bg-black/70 backdrop-blur-sm text-white text-[10px] font-bold px-2 py-1 rounded-md">
                                        #<?= $index + 1 ?>
                                    </div>

                                    <!-- Image -->
                                    <img src="<?= base_url('uploads/products/' . $product->id . '/' . $photo->file_name) ?>" 
                                         alt="Photo <?= $photo->id ?>" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    
                                    <!-- Overlay Actions -->
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-4">
                                        <a href="<?= base_url('seller/products/delete-photo/' . $photo->id) ?>" 
                                           
                                           class="bg-white text-danger hover:bg-red-50 px-3 py-2 rounded-lg text-xs font-bold shadow-sm transform translate-y-2 group-hover:translate-y-0 transition-all duration-300 flex items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                            Supr.
                                        </a>
                                    </div>

                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

        <?php endif; ?>
        
    </div>

<?= $this->endSection() ?>

<?= view('admin/partials/delete_modal') ?>
<?= view('admin/partials/delete_modal_script') ?>