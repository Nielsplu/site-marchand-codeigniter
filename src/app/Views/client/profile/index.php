<?= $this->extend('client/layout/base') ?>

<?= $this->section('header') ?>
    <?php
    $action = '<a href="'. site_url('/') .'" class="px-4 py-2 border border-border rounded-xl hover:bg-white transition text-sm font-bold flex items-center gap-2 bg-gray-50/50 text-gray-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Retour boutique
    </a>';
    ?>
    <?= view('common/header', [
        'title'    => 'Mon Profil',
        'subtitle' => 'Gérez vos informations personnelles',
        'action'   => $action,
        'theme'    => 'accent',
        'initial'  => substr($user->firstname, 0, 1),
        'stats'    => [
            'Membre depuis' => date('Y', strtotime($user->created_at))
        ]
    ]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <div class="max-w-4xl mx-auto grid md:grid-cols-3 gap-8">
        
        <!-- Sidebar Navigation (Optional, skipped for now to keep simple) -->

        <!-- Main Form -->
        <div class="md:col-span-3 space-y-6">
            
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

            <div class="bg-white rounded-2xl shadow-sm border border-border p-8">
                <h3 class="font-bold text-lg text-primary mb-6 border-b border-border pb-2">Informations du compte</h3>
                
                <form action="<?= site_url('client/profile/update') ?>" method="post" class="space-y-6">
                    <?= csrf_field() ?>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                            <input type="text" name="firstname" value="<?= esc($user->firstname) ?>" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                            <input type="text" name="lastname" value="<?= esc($user->lastname) ?>" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent" required>
                        </div>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Numéro de téléphone</label>
                            <input type="tel" name="phone" value="<?= esc($user->phone ?? '') ?>" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent" placeholder="06 12 34 56 78">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date d'anniversaire</label>
                            <input type="date" name="birth_date" value="<?= esc($user->birth_date ?? '') ?>" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="<?= esc($user->email) ?>" class="w-full rounded-lg border-border focus:ring-accent focus:border-accent bg-gray-50" readonly title="Contactez le support pour changer l'email">
                         <p class="text-xs text-muted mt-1">L'email ne peut pas être modifié directement.</p>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit" class="px-6 py-2.5 bg-primary text-white font-bold rounded-xl hover:bg-gray-800 transition shadow-sm">
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>

            <!-- Addresses Section -->
            <div class="bg-white rounded-2xl shadow-sm border border-border p-8">
                <div class="flex justify-between items-center mb-6 border-b border-border pb-2">
                    <h3 class="font-bold text-lg text-primary">Mes Adresses</h3>
                    <a href="<?= site_url('client/addresses/new') ?>" class="text-xs font-bold uppercase text-accent hover:text-accent-hover tracking-wide border border-accent/20 px-3 py-1.5 rounded-lg hover:bg-accent/5 transition">
                        + Nouvelle adresse
                    </a>
                </div>

                <?php if (empty($addresses)): ?>
                    <p class="text-muted text-center py-4">Aucune adresse enregistrée.</p>
                <?php else: ?>
                    <div class="grid md:grid-cols-2 gap-4">
                        <?php foreach($addresses as $addr): ?>
                            <div class="p-4 rounded-xl border border-border hover:border-accent transition group relative">
                                <div class="font-bold text-primary mb-1"><?= esc(trim(($addr->number ?? '') . ' ' . $addr->street)) ?></div>
                                <div class="text-sm text-gray-600 space-y-0.5">
                                    <p><?= esc($addr->postal_code) ?> <?= esc($addr->city) ?></p>
                                    <p><?= esc($addr->country) ?></p>
                                    <?php if(!empty($addr->contact_phone)): ?><p class="text-xs text-muted mt-2">Tel: <?= esc($addr->contact_phone) ?></p><?php endif; ?>
                                </div>
                                <div class="mt-3 pt-3 border-t border-dashed border-border flex justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                     <a href="<?= site_url('client/addresses/' . $addr->id . '/edit') ?>" class="text-xs font-bold text-muted hover:text-accent">Modifier</a>
                                     <a href="<?= site_url('client/addresses/' . $addr->id . '/delete') ?>" class="text-xs font-bold text-red-400 hover:text-red-600" onclick="return confirm('Supprimer cette adresse ?')">Supprimer</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?= $this->endSection() ?>
