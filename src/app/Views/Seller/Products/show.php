<?= $this->extend('layouts/seller') ?>

<?= $this->section('content') ?>
<div class="container">
    <h1><?= esc($product->name) ?></h1>

    <div class="row">
        <div class="col-md-6">
            <!-- Product Images -->
            <?php if (!empty($product->photos)) : ?>
                <div id="productCarousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <?php foreach ($product->photos as $key => $photo) : ?>
                            <div class="carousel-item <?= $key === 0 ? 'active' : '' ?>">
                                <img src="<?= base_url('uploads/products/' . $photo->photo_name) ?>" class="d-block w-100" alt="<?= esc($product->name) ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <a class="carousel-control-prev" href="#productCarousel" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#productCarousel" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            <?php else : ?>
                <img src="<?= base_url('uploads/products/default.png') ?>" class="img-fluid" alt="Default Product Image">
            <?php endif; ?>
        </div>
        <div class="col-md-6">
            <!-- Product Details -->
            <p><?= esc($product->description) ?></p>
            <p><strong>Prix:</strong> <?= esc($product->price) ?> €</p>
            <p><strong>Stock:</strong> <?= esc($product->stock) ?></p>
            <p><strong>Catégorie:</strong> <?= esc($product->category_name) ?></p>
            <p><strong>Vendeur:</strong> <?= esc($product->seller_name) ?></p>
            
            <a href="<?= site_url('seller/products/edit/' . $product->id) ?>" class="btn btn-primary">Modifier</a>
            <a href="<?= site_url('seller/products/delete/' . $product->id) ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">Supprimer</a>
            <a href="<?= site_url('seller/products') ?>" class="btn btn-secondary">Retour à la liste</a>
        </div>
    </div>

    <hr>

    <!-- Product Reviews -->
    <h3>Avis</h3>
    <?php if (!empty($product->reviews)) : ?>
        <?php foreach ($product->reviews as $review) : ?>
            <div class="card mb-2">
                <div class="card-body">
                    <h5 class="card-title">Note: <?= $review->rating ?>/5</h5>
                    <p class="card-text"><?= esc($review->comment) ?></p>
                    <small class="text-muted">Par <?= esc($review->customer_name) ?> le <?= $review->created_at->humanize() ?></small>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <p>Il n'y a pas encore d'avis pour ce produit.</p>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
