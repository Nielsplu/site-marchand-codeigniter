<?= $this->extend('seller/layout/base') ?>

<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto space-y-8">
    
    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-serif text-3xl font-bold text-primary">Modifier le Magasin</h1>
            <p class="text-muted mt-2">Gérez les informations de votre boutique</p>
            <?php if(isset($shop->status)):
                $status = (int)$shop->status;
                $label = null; $cls = '';
                if (defined('SELLER_PENDING') && $status === SELLER_PENDING) { $label='En attente'; $cls='bg-yellow-100 text-yellow-800'; }
                if (defined('SELLER_VALIDATED') && $status === SELLER_VALIDATED) { $label='Validé'; $cls='bg-green-100 text-green-800'; }
                if (defined('SELLER_REFUSED') && $status === SELLER_REFUSED) { $label='Refusé'; $cls='bg-red-100 text-red-800'; }
                if (defined('SELLER_SUSPENDED') && $status === SELLER_SUSPENDED) { $label='Suspendu'; $cls='bg-orange-100 text-orange-800'; }
                if ($label): ?>
                    <p class="mt-3"><span class="px-3 py-1 rounded-full text-xs font-bold <?= $cls ?>"><?= esc($label) ?></span></p>
                <?php endif; endif; ?>
        </div>
        <a href="<?= site_url('seller/shop') ?>" class="px-4 py-2 rounded-xl bg-white border border-border hover:bg-gray-50 transition">Retour</a>
    </div>
<div class="max-w-3xl mx-auto space-y-6">
    <?php if (session()->getFlashdata('message')): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl">
            <?= session()->getFlashdata('message') ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    </div>

    <?php if (session()->getFlashdata('message')): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl">
            <?= session()->getFlashdata('message') ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('seller/shop/update') ?>" method="post" class="bg-white rounded-2xl shadow-sm border border-border p-6 space-y-6">
        <?= csrf_field() ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="col-span-1 md:col-span-2">
                <label class="block text-sm font-medium text-muted mb-1">Nom du magasin</label>
                <input type="text" name="shop_name" value="<?= esc($shop->shop_name ?? '') ?>" class="w-full border border-border rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-accent" required>
            </div>
            <div class="col-span-1 md:col-span-2">
                <label class="block text-sm font-medium text-muted mb-1">Description</label>
                <textarea name="shop_description" rows="6" class="w-full border border-border rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-accent"><?= esc($shop->shop_description ?? '') ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-muted mb-1">SIRET (non modifiable)</label>
                <input type="text" value="<?= esc($shop->siret ?? '') ?>" class="w-full border border-border rounded-xl px-3 py-2 bg-gray-50 text-muted" readonly>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="<?= site_url('seller/shop') ?>" class="px-4 py-2 rounded-xl bg-white border border-border hover:bg-gray-50 transition">Annuler</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-accent text-white hover:bg-accent-hover transition">Enregistrer</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>