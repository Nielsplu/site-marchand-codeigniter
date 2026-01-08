<?= $this->extend('seller/layout/base') ?>

<?= $this->section('content') ?>

    <div class="max-w-4xl mx-auto space-y-8">
        
        <!-- Header -->
        <div class="border-b border-border pb-6">
            <h1 class="font-serif text-3xl font-bold text-primary">Nouveau Produit</h1>
            <p class="text-muted mt-1">Remplissez les informations de base pour créer votre fiche produit. Vous pourrez ajouter des photos à l'étape suivante.</p>
        </div>

        <!-- Feedback -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center gap-3">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('seller/products') ?>" method="POST" class="space-y-8">
            <?= csrf_field() ?>

            <div class="grid lg:grid-cols-3 gap-8">
                
                <!-- Main Info -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-border p-6 md:p-8 space-y-6">
                        <h3 class="font-bold text-lg text-primary border-b border-border pb-2">Informations Principales</h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom du produit <span class="text-red-500">*</span></label>
                            <input type="text" name="title" value="<?= old('title') ?>" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2.5 px-3 bg-gray-50/50" required placeholder="Ex: Chaise Vintage Scandinave">
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Prix (€) <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="number" step="0.01" name="price" value="<?= old('price') ?>" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2.5 pl-3 pr-8 bg-gray-50/50" required placeholder="0.00">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-500">€</div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Stock initial <span class="text-red-500">*</span></label>
                                <input type="number" name="stock_available" value="<?= old('stock_available', 1) ?>" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2.5 px-3 bg-gray-50/50" required min="1">
                            </div>
                        </div>

                         <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Dimensions <span class="text-red-500">*</span></label>
                                <input type="text" name="dimensions" value="<?= old('dimensions') ?>" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2.5 px-3 bg-gray-50/50" required placeholder="Ex: 20x30x10 cm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Matériaux</label>
                                <input type="text" name="material" value="<?= old('material') ?>" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2.5 px-3 bg-gray-50/50" placeholder="Ex: Bois, Métal...">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie <span class="text-red-500">*</span></label>
                            <select name="category_id" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2.5 px-3 bg-gray-50/50" required>
                                <option value="">-- Sélectionner une catégorie --</option>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?= $cat->id ?>" <?= (old('category_id') == $cat->id) ? 'selected' : '' ?>>
                                        <?= esc($cat->name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-border p-6 md:p-8 space-y-6">
                        <h3 class="font-bold text-lg text-primary border-b border-border pb-2">Description</h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description courte</label>
                            <textarea name="short_description" rows="2" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2 px-3 bg-gray-50/50" placeholder="Une phrase d'accroche pour les listes..."><?= old('short_description') ?></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description complète</label>
                            <textarea name="long_description" rows="5" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent text-sm py-2 px-3 bg-gray-50/50" placeholder="Tous les détails de votre produit..."><?= old('long_description') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-border p-6 space-y-4">
                        <h3 class="font-bold text-lg text-primary">Publication</h3>
                        <p class="text-sm text-muted">Le produit sera créé avec le statut <span class="font-bold text-amber-600">En attente</span> de validation administrateur.</p>
                        
                        <hr class="border-border">

                        <div class="flex flex-col gap-3">
                            <a href="<?= base_url('seller/products') ?>" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-center text-sm font-medium hover:bg-gray-50 transition-colors">
                                Annuler
                            </a>
                            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-gray-800 transition-colors shadow-lg shadow-primary/20">
                                Continuer vers les Photos &rarr;
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>

<?= $this->endSection() ?>
