<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= esc($titre) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { cream: '#fdfcf8', accent: '#b4690e', primary: '#111827', border: '#e2e8f0' },
                    fontFamily: { sans: ['Onest', 'sans-serif'], serif: ['Playfair Display', 'serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-cream text-primary font-sans p-8">

    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <a href="<?= site_url('admin/commandes') ?>" class="text-sm font-bold text-muted hover:text-accent">← Retour à la liste</a>
            <h1 class="font-serif text-3xl font-bold">Commande <?= esc($commande->reference) ?></h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-border">
                <h2 class="text-xs font-bold uppercase text-accent mb-4 tracking-widest">Informations Client</h2>
                <p class="font-bold text-lg"><?= esc($commande->prenom) ?> <?= esc($commande->nom) ?></p>
                <p class="text-sm text-gray-600"><?= esc($commande->email) ?></p>
                <p class="text-sm text-gray-600 mt-2">📞 <?= esc($commande->telephone ?? 'Non renseigné') ?></p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-border">
                <h2 class="text-xs font-bold uppercase text-accent mb-4 tracking-widest">Adresse de Livraison</h2>
                <p class="text-sm leading-relaxed">
                    <?= esc($commande->adresse_liv_rue) ?><br>
                    <?= esc($commande->adresse_liv_cp) ?> <?= esc($commande->adresse_liv_ville) ?><br>
                    <span class="font-bold"><?= esc($commande->adresse_liv_pays) ?></span>
                </p>
                <p class="text-xs mt-4 text-gray-500 uppercase tracking-tighter">Mode : <?= esc($commande->mode_livraison) ?></p>
            </div>

            <div class="bg-primary text-white p-6 rounded-2xl shadow-lg md:col-span-2 flex justify-between items-center">
                <div>
                    <p class="text-xs opacity-70 uppercase font-bold tracking-widest">Statut actuel</p>
                    <p class="text-xl font-bold"><?= esc($commande->statut) ?></p>
                </div>
                <div class="text-right">
                    <p class="text-xs opacity-70 uppercase font-bold tracking-widest">Total TTC</p>
                    <p class="font-serif text-4xl font-bold"><?= number_format($commande->total_ttc, 2, ',', ' ') ?> €</p>
                    <p class="text-[10px] opacity-50">Dont frais de port : <?= number_format($commande->frais_port, 2) ?> €</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>