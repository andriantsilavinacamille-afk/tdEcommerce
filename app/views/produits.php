<!-- ***** Page heading ***** -->
<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= e($categorie['nom']) ?></h2>
                    <span><?= count($produits) ?> produit<?= count($produits) > 1 ? 's' : '' ?> dans cette catégorie</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ***** Products Area Starts ***** -->
<section class="section" id="products">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading">
                    <h2><?= e($categorie['nom']) ?> Latest Products</h2>
                    <span>Check out all of our products.</span>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <?php if (!$produits): ?>
                <div class="col-lg-12 text-center"><p>Aucun produit dans cette catégorie pour le moment.</p></div>
            <?php endif; ?>
            <?php foreach ($produits as $p): ?>
                <div class="col-lg-4">
                    <?php Flight::render('partials/item', ['p' => $p]); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!-- ***** Products Area Ends ***** -->
