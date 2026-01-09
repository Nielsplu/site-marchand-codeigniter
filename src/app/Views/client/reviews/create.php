<?= $this->extend('client/layout/base') ?>

<?= $this->section('header') ?>
    <?php
    $action = '<a href="'. site_url('/') .'" class="px-4 py-2 border border-border rounded-xl hover:bg-white transition text-sm font-bold flex items-center gap-2 bg-gray-50/50 text-gray-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Retour boutique
    </a>';
    ?>
    <?= view('common/header', [
        'title'    => 'Rédiger un avis',
        'subtitle' => 'Partagez votre expérience',
        'action'   => $action,
        'theme'    => 'accent',
        'initial'  => 'A'
    ]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-border overflow-hidden">
            
             <!-- Product Recap -->
            <div class="p-6 border-b border-border bg-gray-50/50 flex items-center gap-4">
                <div class="w-16 h-16 bg-white rounded-lg border border-border flex items-center justify-center">
                     <?php if(!empty($product->image)): ?>
                        <img src="<?= base_url('uploads/products/' . $product->id . '/' . $product->image) ?>" class="w-full h-full object-cover rounded-lg">
                    <?php else: ?>
                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <?php endif; ?>
                </div>
                <div>
                    <h3 class="font-bold text-primary"><?= esc($product->title) ?></h3>
                    <p class="text-sm text-muted"><?= esc($product->short_description ?? 'Produit #' . $product->id) ?></p>
                </div>
            </div>

            <form action="<?= site_url('client/reviews/save') ?>" method="post" class="p-8 space-y-6">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= $product->id ?>">

                <!-- Rating -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Note globale</label>
                    <div class="flex items-center gap-2 group">
                        <?php for($i=1; $i<=5; $i++): ?>
                            <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>" class="hidden peer">
                            <label for="star<?= $i ?>" class="cursor-pointer text-gray-300 hover:text-accent peer-checked:text-accent transition">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            </label>
                        <?php endfor; ?>
                    </div>
                    <p class="text-xs text-muted mt-1">Sélectionnez le nombre d'étoiles.</p>
                </div>

                <!-- Comment -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Votre commentaire</label>
                    <textarea name="comment" rows="5" class="w-full rounded-xl border-border focus:ring-accent focus:border-accent p-3" placeholder="Qu'avez-vous pensé de ce produit ? (Qualité, livraison, conformité...)" required></textarea>
                </div>

                <button type="submit" class="w-full py-3 bg-primary text-white font-bold rounded-xl hover:bg-gray-800 transition shadow-lg shadow-primary/20">
                    Publier mon avis
                </button>

            </form>
        </div>
    </div>
    
    <script>
        // Simple script to highlight stars on click/hover if standard CSS peer-checked isn't enough for previous siblings
        // But here I'm relying on simple implementation. 
        // For better UX, usually JS is used to highlight all stars BEFORE the hovered one.
        // Let's add a small script for that visual effect.
        const starLabels = document.querySelectorAll('label[for^="star"]');
        starLabels.forEach((label, idx) => {
            label.addEventListener('click', () => {
                // Reset all
                starLabels.forEach(l => l.classList.remove('text-accent'));
                starLabels.forEach(l => l.classList.add('text-gray-300'));
                
                // Highlight up to clicked
                for(let i=0; i<=idx; i++) {
                    starLabels[i].classList.remove('text-gray-300');
                    starLabels[i].classList.add('text-accent');
                }
            });
        });
    </script>

<?= $this->endSection() ?>
